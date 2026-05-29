<!DOCTYPE html>
<html>
<head>
    <title>Test API Laporan Absensi</title>
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <style>
        body { font-family: Arial, sans-serif; padding: 20px; }
        .test { margin: 10px 0; padding: 10px; border: 1px solid #ddd; }
        .success { background: #d4edda; }
        .error { background: #f8d7da; }
        pre { background: #f5f5f5; padding: 10px; overflow-x: auto; }
    </style>
</head>
<body>
    <h1>Test API Laporan Absensi</h1>
    
    <button onclick="testKaryawanAPI()">Test Get Karyawan</button>
    <button onclick="testJabatanAPI()">Test Get Jabatan</button>
    <button onclick="testLaporanAPI()">Test Get Laporan</button>
    <button onclick="clearResults()">Clear</button>
    
    <div id="results"></div>
    
    <script>
        function testKaryawanAPI() {
            $.getJSON('http://localhost/payrol_ryanctr/index.php/Back_Karyawan/get_all')
                .done(function(data) {
                    showResult('Karyawan API', true, 'Berhasil! Total: ' + data.length + ' karyawan', data);
                })
                .fail(function(xhr, status, error) {
                    showResult('Karyawan API', false, 'Error: ' + error, xhr.responseText);
                });
        }
        
        function testJabatanAPI() {
            $.getJSON('http://localhost/payrol_ryanctr/index.php/Back_Jabatan/get_all')
                .done(function(data) {
                    showResult('Jabatan API', true, 'Berhasil! Total: ' + data.length + ' jabatan', data);
                })
                .fail(function(xhr, status, error) {
                    showResult('Jabatan API', false, 'Error: ' + error, xhr.responseText);
                });
        }
        
        function testLaporanAPI() {
            var params = {
                filter_type: 'periode',
                tanggal_mulai: '<?php echo date('Y-m-d', strtotime('-7 days')); ?>',
                tanggal_selesai: '<?php echo date('Y-m-d'); ?>'
            };
            
            $.getJSON('http://localhost/payrol_ryanctr/index.php/Back_Laporan_Absen/get_laporan_absensi', params)
                .done(function(response) {
                    if (response.status === 'success') {
                        showResult('Laporan API', true, 'Berhasil! Total: ' + response.data.length + ' records', response);
                    } else {
                        showResult('Laporan API', false, 'Response status: ' + response.status, response);
                    }
                })
                .fail(function(xhr, status, error) {
                    showResult('Laporan API', false, 'Error: ' + error, xhr.responseText);
                });
        }
        
        function showResult(title, success, message, data) {
            var html = '<div class="test ' + (success ? 'success' : 'error') + '">';
            html += '<h3>' + title + '</h3>';
            html += '<p>' + message + '</p>';
            html += '<pre>' + JSON.stringify(data, null, 2) + '</pre>';
            html += '</div>';
            $('#results').append(html);
        }
        
        function clearResults() {
            $('#results').html('');
        }
    </script>
</body>
</html>
