<?php

// Choose the current private LAN IPv4 address, not loopback or a container IP.
function selectReceiptLanHost($interfaces, $routes) {
    $candidates = [];
    foreach ($interfaces as $name => $interface) {
        if (empty($interface["up"])) { continue; }
        // Ignore common virtual, VPN and container interfaces.
        if (preg_match('/^(?:lo$|docker|br-|veth|virbr|vboxnet|vmnet|cni|flannel|podman|tun|tap|wg|tailscale|zt)/i', $name)) {
            continue;
        }
        foreach ($interface["unicast"] ?? [] as $entry) {
            $host = $entry["address"] ?? "";
            if (!filter_var($host, FILTER_VALIDATE_IP, FILTER_FLAG_IPV4)) { continue; }
            if (preg_match('/^(10[.]|192[.]168[.]|172[.](1[6-9]|2[0-9]|3[01])[.])/', $host)) {
                $candidates[$name][] = $host;
            }
        }
    }

    // Linux: prefer the active default-route interface with the lowest metric.
    // This normally selects Wi-Fi or Ethernet instead of an unrelated adapter.
    $preferred = "";
    $bestMetric = PHP_INT_MAX;
    foreach ($routes as $line) {
        $fields = preg_split('/\s+/', trim($line));
        if (count($fields) < 8 || !isset($candidates[$fields[0]])) { continue; }
        if ($fields[1] !== "00000000" || $fields[7] !== "00000000") { continue; }
        if (!(hexdec($fields[3]) & 1) || !ctype_digit($fields[6])) { continue; }
        $metric = (int) $fields[6];
        if ($metric < $bestMetric) {
            $bestMetric = $metric;
            $preferred = $fields[0];
        }
    }
    if ($preferred !== "") {
        return $candidates[$preferred][0];
    }

    // Without a default route (e.g. an isolated LAN), use an unambiguous IP.
    // This also works on systems without /proc/net/route.
    $addresses = [];
    foreach ($candidates as $hosts) {
        foreach ($hosts as $host) { $addresses[] = $host; }
    }
    $addresses = array_values(array_unique($addresses));
    return count($addresses) === 1 ? $addresses[0] : "";
}

// Detect afresh for each PDF; no hardcoded IP, config file or shell command.
function receiptLanHost() {
    // A browser already using a LAN IP or hosted domain keeps its own URL.
    // Do not send the server's private addresses to remote clients.
    if (!in_array($_SERVER["REMOTE_ADDR"] ?? "", ["127.0.0.1", "::1", "::ffff:127.0.0.1"], true)) {
        return "";
    }
    if (!function_exists("net_get_interfaces")) { return ""; }
    $interfaces = @net_get_interfaces();
    if (!is_array($interfaces)) { return ""; }
    $routes = [];
    if (is_readable("/proc/net/route")) {
        $routes = @file("/proc/net/route", FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES) ?: [];
    }
    return selectReceiptLanHost($interfaces, $routes);
}

