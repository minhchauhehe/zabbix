<?php
// Zabbix API URL
$api_url = "http://localhost/zabbix/api_jsonrpc.php";

// API Token (Cần đảm bảo token này có quyền Admin/Cấu tạo dashboard)
$api_token = "2451ab37590325c05479b22cd74ee3dcc6aeb8adc13bd9816006ca89e391182f";

// ITEMID - Đảm bảo các ID này tồn tại trong hệ thống của bạn
$CPU_ITEMID      = "42269";
$RAM_ITEMID      = "42270";
$NET_SENT_ITEMID = "69357";
$NET_RECV_ITEMID = "69351";
$DISK_USED_ITEMID = "69338";
$DISK_FREE_ITEMID = "69341";

// Cấu trúc Request
$request = [
    "jsonrpc" => "2.0",
    "method" => "dashboard.create",
    "params" => [
        "name" => "Server Dashboard (PHP)",
        "display_period" => 30,
        "auto_start" => 1,
        "pages" => [
            [
                "name" => "Main Performance",
                "widgets" => [
                    // --- CPU Gauge (Nửa trái hàng 1) ---
                    [
                        "type" => "gauge",
                        "name" => "CPU Usage",
                        "x" => 0, "y" => 0, "width" => 12, "height" => 5,
                        "fields" => [
                            ["type" => 4, "name" => "itemid.0", "value" => $CPU_ITEMID],
                            ["type" => 1, "name" => "min", "value" => "0"],
                            ["type" => 1, "name" => "max", "value" => "100"]
                        ]
                    ],
                    // --- RAM Gauge (Nửa phải hàng 1) ---
                    [
                        "type" => "gauge",
                        "name" => "RAM Usage",
                        "x" => 12, "y" => 0, "width" => 12, "height" => 5,
                        "fields" => [
                            ["type" => 4, "name" => "itemid.0", "value" => $RAM_ITEMID],
                            ["type" => 1, "name" => "min", "value" => "0"],
                            ["type" => 1, "name" => "max", "value" => "100"]
                        ]
                    ],
                    // --- Network Graph (Full hàng 2) ---
                    [
                        "type" => "svggraph",
                        "name" => "Network Traffic",
                        "x" => 0, "y" => 5, "width" => 24, "height" => 5,
                        "fields" => [
                            ["type" => 4, "name" => "ds.0.itemid.0", "value" => $NET_SENT_ITEMID],
                            ["type" => 4, "name" => "ds.1.itemid.0", "value" => $NET_RECV_ITEMID]
                        ]
                    ],
                    // --- Disk Pie Chart (Full hàng 3) ---
                    [
                        "type" => "piechart",
                        "name" => "Disk Usage",
                        "x" => 0, "y" => 10, "width" => 24, "height" => 5,
                        "fields" => [
                            ["type" => 4, "name" => "ds.0.itemid.0", "value" => $DISK_USED_ITEMID],
                            ["type" => 4, "name" => "ds.1.itemid.0", "value" => $DISK_FREE_ITEMID]
                        ]
                    ]
                ]
            ]
        ]
    ],
    "id" => 1
];

// Thiết lập Header và Method cho Request
$options = [
    "http" => [
        "header"  => "Content-Type: application/json\r\n" .
                     "Authorization: Bearer " . $api_token . "\r\n",
        "method"  => "POST",
        "content" => json_encode($request)
    ]
];

$context  = stream_context_create($options);
$response = file_get_contents($api_url, false, $context);

// Kiểm tra lỗi hệ thống (như URL sai)
if ($response === FALSE) {
    die("Lỗi: Không thể kết nối tới Zabbix API.");
}

// In kết quả từ Zabbix
echo "\n--- Kết quả trả về từ Zabbix ---\n";
echo $response . "\n";

$result = json_decode($response, true);
if (isset($result['result']['dashboardids'])) {
    echo "✅ Thành công! Dashboard ID: " . $result['result']['dashboardids'][0] . "\n";
} elseif (isset($result['error'])) {
    echo "❌ Lỗi API: " . $result['error']['data'] . " - " . $result['error']['message'] . "\n";
}
?>