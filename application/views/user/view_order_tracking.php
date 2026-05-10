<?php require(APPPATH . 'views/layouts/header.php'); ?>    
<?php require(APPPATH . 'views/layouts/nav.php'); ?>

<style>
    #map {
        height: 550px;
        width: 100%;
        border-radius: 16px;
        box-shadow: 0 10px 30px rgba(0,0,0,0.1);
        margin-top: 20px;
        border: 2px solid #fff;
    }
    .tracking-info {
        background: var(--surface-color);
        padding: 30px;
        border-radius: 16px;
        box-shadow: 0 4px 20px rgba(0,0,0,0.06);
        margin-bottom: 30px;
    }
    /* Hide Leaflet Routing Machine instructions (which are in English) */
    .leaflet-routing-container {
        display: none !important; 
    }
    .tracking-badge {
        background: linear-gradient(135deg, #0e8ce4, #0052a3);
        color: white;
        padding: 10px 20px;
        border-radius: 30px;
        font-weight: 600;
        display: inline-block;
        box-shadow: 0 4px 10px rgba(14, 140, 228, 0.3);
    }
</style>

<!-- Leaflet Routing Machine CSS -->
<link rel="stylesheet" href="https://unpkg.com/leaflet-routing-machine@latest/dist/leaflet-routing-machine.css" />

<div class="container" style="margin-top: 50px; margin-bottom: 80px;">
    <div class="row">
        <div class="col-md-12">
            <h3 style="color: var(--text-primary); margin-bottom: 30px; font-weight: 700; display:flex; align-items:center; gap:10px;">
                <i class="fa fa-shipping-fast" style="color: var(--primary-color); font-size: 28px;"></i> Lộ Trình Giao Hàng <span style="color:#888; font-size: 20px;">(Mã ĐH: #<?php echo $madonhang; ?>)</span>
            </h3>
            
            <div class="tracking-info">
                <div class="row align-items-center mb-4">
                    <div class="col-md-4 text-center text-md-left mb-3 mb-md-0">
                        <h5 style="font-weight: 600; color: #555;"><i class="fa fa-store" style="color: var(--secondary-color);"></i> Điểm Xuất Phát</h5>
                        <p class="mb-0 text-muted">Kho hàng ThreeTech, Hà Nội</p>
                    </div>
                    <div class="col-md-4 text-center mb-3 mb-md-0">
                        <div class="tracking-badge">
                            <i class="fa fa-motorcycle"></i> Kiểm Tra Lộ Trình
                        </div>
                    </div>
                    <div class="col-md-4 text-center text-md-right">
                        <h5 style="font-weight: 600; color: #555;"><i class="fa fa-home" style="color: #28a745;"></i> Điểm Đến</h5>
                        <p class="mb-0 text-muted">Địa chỉ nhận hàng của bạn</p>
                    </div>
                </div>
                
                <!-- Bản đồ Leaflet -->
                <div id="map"></div>
                
                <div class="text-center mt-5">
                    <a href="<?php echo base_url('khach-hang'); ?>" class="btn-outline-modern" style="padding: 12px 30px; text-decoration: none;">
                        <i class="fa fa-arrow-left"></i> Quay Lại Lịch Sử
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>

<?php require(APPPATH . 'views/layouts/footer.php'); ?>

<!-- Leaflet JS -->
<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js" integrity="sha256-20nQCchB9co0qIjJZRGuk2/Z9VM+kNiyxNV1lvTlZBo=" crossorigin=""></script>
<!-- Leaflet Routing Machine JS -->
<script src="https://unpkg.com/leaflet-routing-machine@latest/dist/leaflet-routing-machine.js"></script>

<script>
    document.addEventListener("DOMContentLoaded", function() {
        // Tọa độ giả lập Kho hàng (Điểm A)
        var storeCoords = [21.028511, 105.804817]; // Láng Thượng, Đống Đa, HN
        
        // Tọa độ giả lập Nhà khách hàng (Điểm B - Random lân cận khoảng vài km)
        var customerCoords = [
            21.028511 + (Math.random() * 0.04 - 0.02), 
            105.804817 + (Math.random() * 0.04 - 0.02)
        ]; 

        // Khởi tạo bản đồ 
        var map = L.map('map').setView(storeCoords, 14);

        // Thêm layer bản đồ từ OpenStreetMap (Giao diện Tiếng Việt mặc định tùy theo IP)
        L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
            attribution: '&copy; Bản đồ bởi <a href="https://www.openstreetmap.org/copyright">OpenStreetMap</a>'
        }).addTo(map);

        // Định dạng icon
        var storeIcon = L.icon({
            iconUrl: 'https://cdn-icons-png.flaticon.com/512/3050/3050430.png',
            iconSize: [45, 45],
            iconAnchor: [22, 45],
            popupAnchor: [0, -40]
        });
        
        var customerIcon = L.icon({
            iconUrl: 'https://cdn-icons-png.flaticon.com/512/2555/2555523.png',
            iconSize: [45, 45],
            iconAnchor: [22, 45],
            popupAnchor: [0, -40]
        });

        var shipperIcon = L.icon({
            iconUrl: 'https://cdn-icons-png.flaticon.com/512/2766/2766324.png',
            iconSize: [50, 50],
            iconAnchor: [25, 50],
            popupAnchor: [0, -45]
        });

        // Đánh dấu Kho và Khách hàng lên bản đồ
        L.marker(storeCoords, {icon: storeIcon}).addTo(map).bindPopup("<b style='font-size: 14px; color: #0e8ce4;'>Kho ThreeTech</b><br>Đã xuất kho.");
        L.marker(customerCoords, {icon: customerIcon}).addTo(map).bindPopup("<b style='font-size: 14px; color: #28a745;'>Nhà Của Bạn</b><br>Đang chờ nhận hàng.");
        
        var shipperMarker = L.marker(storeCoords, {icon: shipperIcon}).addTo(map).bindPopup("<b style='font-size: 14px; color: #ff9800;'>Shipper Đang Giao</b><br>Đang di chuyển trên đường...");

        // Sử dụng Leaflet Routing Machine để vẽ đường ĐI THỰC TẾ trên đường bộ
        var routingControl = L.Routing.control({
            waypoints: [
                L.latLng(storeCoords[0], storeCoords[1]),
                L.latLng(customerCoords[0], customerCoords[1])
            ],
            routeWhileDragging: false,
            addWaypoints: false,
            fitSelectedRoutes: true,
            showAlternatives: false,
            lineOptions: {
                styles: [{color: '#0e8ce4', opacity: 0.8, weight: 6}]
            },
            createMarker: function() { return null; } // Ẩn các marker mặc định của Routing Machine
        }).addTo(map);

        // Chờ dữ liệu đường đi thực tế tải về để mô phỏng Shipper chạy dọc theo tuyến đường
        routingControl.on('routesfound', function(e) {
            var routes = e.routes;
            var coordinates = routes[0].coordinates; // Tất cả các điểm trên đường đi thực tế
            
            // Đặt shipper ở vị trí giữa đoạn đường để mô phỏng đang giao
            var midIndex = Math.floor(coordinates.length / 2);
            shipperMarker.setLatLng([coordinates[midIndex].lat, coordinates[midIndex].lng]);
            
            // Animation shipper di chuyển
            var currentIndex = midIndex;
            setInterval(function() {
                if (currentIndex < coordinates.length - 1) {
                    currentIndex++;
                    var nextPoint = coordinates[currentIndex];
                    shipperMarker.setLatLng([nextPoint.lat, nextPoint.lng]);
                }
            }, 1000); // 1 giây tiến lên 1 điểm trên đường bộ
        });
    });
</script>
