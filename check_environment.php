<?php
/**
 * Environment Checker
 * File ini untuk mengecek environment mode (development/production)
 * Akses: http://your-domain.com/check_environment.php
 * 
 * PENTING: DELETE file ini setelah selesai testing!
 */

require_once "Module/Config/Env.php";

?>
<!DOCTYPE html>
<html>
<head>
    <title>Environment Check - SIPEMDES</title>
    <meta charset="utf-8">
    <style>
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: #f5f5f5;
            padding: 20px;
        }
        .container {
            max-width: 800px;
            margin: 0 auto;
            background: white;
            padding: 30px;
            border-radius: 10px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
        }
        h1 {
            color: #333;
            border-bottom: 3px solid #007bff;
            padding-bottom: 10px;
        }
        .status {
            padding: 15px;
            margin: 20px 0;
            border-radius: 5px;
            font-size: 18px;
            font-weight: bold;
        }
        .development {
            background: #fff3cd;
            border: 2px solid #ffc107;
            color: #856404;
        }
        .production {
            background: #d4edda;
            border: 2px solid #28a745;
            color: #155724;
        }
        .info-box {
            background: #e7f3ff;
            border-left: 4px solid #007bff;
            padding: 15px;
            margin: 15px 0;
        }
        .info-box h3 {
            margin-top: 0;
            color: #007bff;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin: 15px 0;
        }
        table th, table td {
            padding: 10px;
            text-align: left;
            border-bottom: 1px solid #ddd;
        }
        table th {
            background: #f8f9fa;
            font-weight: bold;
        }
        .warning {
            background: #f8d7da;
            border: 2px solid #dc3545;
            color: #721c24;
            padding: 15px;
            margin: 20px 0;
            border-radius: 5px;
        }
        .success {
            background: #d4edda;
            border: 2px solid #28a745;
            color: #155724;
            padding: 15px;
            margin: 20px 0;
            border-radius: 5px;
        }
        code {
            background: #f4f4f4;
            padding: 2px 6px;
            border-radius: 3px;
            font-family: 'Courier New', monospace;
        }
    </style>
</head>
<body>
    <div class="container">
        <h1>🔍 Environment Check - SIPEMDES</h1>
        
        <?php if (ENVIRONMENT === 'development'): ?>
        <div class="status development">
            ⚠️ MODE: DEVELOPMENT
        </div>
        <?php else: ?>
        <div class="status production">
            ✅ MODE: PRODUCTION
        </div>
        <?php endif; ?>

        <div class="info-box">
            <h3>Server Information</h3>
            <table>
                <tr>
                    <th>Setting</th>
                    <th>Value</th>
                </tr>
                <tr>
                    <td>Environment Mode</td>
                    <td><strong><?php echo ENVIRONMENT; ?></strong></td>
                </tr>
                <tr>
                    <td>HTTP Host</td>
                    <td><?php echo $_SERVER['HTTP_HOST'] ?? 'N/A'; ?></td>
                </tr>
                <tr>
                    <td>Server Name</td>
                    <td><?php echo $_SERVER['SERVER_NAME'] ?? 'N/A'; ?></td>
                </tr>
                <tr>
                    <td>Document Root</td>
                    <td><?php echo $_SERVER['DOCUMENT_ROOT'] ?? 'N/A'; ?></td>
                </tr>
                <tr>
                    <td>PHP Version</td>
                    <td><?php echo PHP_VERSION; ?></td>
                </tr>
                <tr>
                    <td>Display Errors</td>
                    <td><?php echo ini_get('display_errors') ? 'ON' : 'OFF'; ?></td>
                </tr>
                <tr>
                    <td>Error Reporting</td>
                    <td><?php echo error_reporting(); ?></td>
                </tr>
                <tr>
                    <td>Log Errors</td>
                    <td><?php echo ini_get('log_errors') ? 'ON' : 'OFF'; ?></td>
                </tr>
                <tr>
                    <td>Error Log File</td>
                    <td><?php echo ini_get('error_log') ?: 'Default'; ?></td>
                </tr>
                <tr>
                    <td>Output Buffering</td>
                    <td><?php echo ob_get_level() > 0 ? 'ACTIVE (Level: ' . ob_get_level() . ')' : 'INACTIVE'; ?></td>
                </tr>
                <tr>
                    <td>Session Status</td>
                    <td><?php 
                        $status = session_status();
                        echo $status === PHP_SESSION_DISABLED ? 'DISABLED' : 
                             ($status === PHP_SESSION_NONE ? 'NOT STARTED' : 'ACTIVE');
                    ?></td>
                </tr>
            </table>
        </div>

        <?php if (ENVIRONMENT === 'development'): ?>
        <div class="warning">
            <h3>⚠️ Development Mode Active</h3>
            <p>Anda sedang dalam mode <strong>DEVELOPMENT</strong>. Ini normal jika testing di localhost/XAMPP.</p>
            <p><strong>Jika ini adalah server PRODUCTION</strong>, ubah setting di <code>Module/Config/Env.php</code>:</p>
            <pre style="background: #2d2d2d; color: #fff; padding: 10px; border-radius: 5px;">
// Uncomment baris ini untuk force production mode:
define('ENVIRONMENT', 'production');</pre>
        </div>
        <?php else: ?>
        <div class="success">
            <h3>✅ Production Mode Active</h3>
            <p>Environment sudah benar untuk server production.</p>
            <ul>
                <li>Display Errors: <strong>OFF</strong></li>
                <li>Error Logging: <strong>ON</strong></li>
                <li>Output Buffering: <strong>ACTIVE</strong></li>
            </ul>
        </div>
        <?php endif; ?>

        <div class="info-box">
            <h3>📋 Detection Logic</h3>
            <p>Environment di-detect sebagai <strong><?php echo ENVIRONMENT; ?></strong> karena:</p>
            <ul>
                <?php
                $isLocalhost = isset($_SERVER['HTTP_HOST']) && (
                    strpos($_SERVER['HTTP_HOST'], 'localhost') !== false || 
                    strpos($_SERVER['HTTP_HOST'], '127.0.0.1') !== false
                );
                $isXampp = isset($_SERVER['DOCUMENT_ROOT']) && strpos($_SERVER['DOCUMENT_ROOT'], 'xampp') !== false;
                ?>
                <li>Localhost detected: <strong><?php echo $isLocalhost ? 'YES' : 'NO'; ?></strong></li>
                <li>XAMPP detected: <strong><?php echo $isXampp ? 'YES' : 'NO'; ?></strong></li>
            </ul>
        </div>

        <div class="warning">
            <h3>🔒 SECURITY WARNING</h3>
            <p><strong>DELETE file ini (<code>check_environment.php</code>) setelah selesai testing!</strong></p>
            <p>File ini menampilkan informasi sensitif tentang server configuration.</p>
        </div>

        <p style="text-align: center; color: #999; margin-top: 30px;">
            <small>Generated: <?php echo date('Y-m-d H:i:s'); ?></small>
        </p>
    </div>
</body>
</html>
