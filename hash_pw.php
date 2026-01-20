<?php
/**
 * Password Hash Generator
 * File: hash_password.php
 * 
 * Cara penggunaan:
 * 1. Letakkan file ini di folder public/
 * 2. Buka di browser: http://localhost/aplikasi-sekolah-dasar/public/hash_password.php
 * 3. Atau jalankan via CLI: php hash_password.php
 */

// Jika dijalankan via CLI
if (php_sapi_name() === 'cli') {
    echo "=== Password Hash Generator ===\n\n";
    
    // Input password via CLI
    echo "Masukkan password yang ingin di-hash: ";
    $password = trim(fgets(STDIN));
    
    if (empty($password)) {
        echo "Error: Password tidak boleh kosong!\n";
        exit(1);
    }
    
    // Generate hash
    $hashed = password_hash($password, PASSWORD_BCRYPT, ['cost' => 10]);
    
    echo "\nPassword asli  : " . $password . "\n";
    echo "Password hash  : " . $hashed . "\n";
    echo "Panjang hash   : " . strlen($hashed) . " karakter\n\n";
    
    // Verifikasi
    if (password_verify($password, $hashed)) {
        echo "✓ Verifikasi berhasil! Hash valid.\n";
    }
    
    echo "\nCopy hash di atas untuk disimpan di database.\n";
    exit(0);
}

// Jika dijalankan via browser
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Password Hash Generator</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
            padding: 20px;
        }
        .container {
            background: white;
            padding: 40px;
            border-radius: 10px;
            box-shadow: 0 20px 60px rgba(0,0,0,0.3);
            max-width: 600px;
            width: 100%;
        }
        h1 {
            color: #333;
            margin-bottom: 10px;
            font-size: 28px;
        }
        .subtitle {
            color: #666;
            margin-bottom: 30px;
            font-size: 14px;
        }
        .form-group {
            margin-bottom: 20px;
        }
        label {
            display: block;
            margin-bottom: 8px;
            color: #333;
            font-weight: 600;
        }
        input[type="text"],
        input[type="password"],
        textarea {
            width: 100%;
            padding: 12px;
            border: 2px solid #ddd;
            border-radius: 5px;
            font-size: 14px;
            transition: border-color 0.3s;
        }
        input[type="text"]:focus,
        input[type="password"]:focus,
        textarea:focus {
            outline: none;
            border-color: #667eea;
        }
        textarea {
            resize: vertical;
            min-height: 100px;
            font-family: 'Courier New', monospace;
        }
        .btn {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 12px 30px;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            font-size: 16px;
            font-weight: 600;
            width: 100%;
            transition: transform 0.2s;
        }
        .btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(0,0,0,0.2);
        }
        .btn:active {
            transform: translateY(0);
        }
        .result {
            margin-top: 20px;
            padding: 20px;
            background: #f8f9fa;
            border-radius: 5px;
            border-left: 4px solid #28a745;
        }
        .result h3 {
            color: #28a745;
            margin-bottom: 10px;
        }
        .hash-output {
            background: white;
            padding: 12px;
            border-radius: 4px;
            word-break: break-all;
            font-family: 'Courier New', monospace;
            font-size: 13px;
            margin: 10px 0;
            border: 1px solid #ddd;
        }
        .copy-btn {
            background: #28a745;
            color: white;
            padding: 8px 20px;
            border: none;
            border-radius: 4px;
            cursor: pointer;
            font-size: 14px;
            margin-top: 10px;
        }
        .copy-btn:hover {
            background: #218838;
        }
        .separator {
            margin: 30px 0;
            text-align: center;
            position: relative;
        }
        .separator:before {
            content: '';
            position: absolute;
            left: 0;
            top: 50%;
            width: 100%;
            height: 1px;
            background: #ddd;
        }
        .separator span {
            background: white;
            padding: 0 20px;
            position: relative;
            color: #999;
            font-size: 12px;
            font-weight: 600;
        }
        .btn-verify {
            background: linear-gradient(135deg, #28a745 0%, #20c997 100%);
        }
        .result-success {
            border-left-color: #28a745;
        }
        .result-error {
            border-left-color: #dc3545;
            background: #fff5f5;
        }
        .result-error h3 {
            color: #dc3545;
        }
        .info {
            background: #e7f3ff;
            padding: 15px;
            border-radius: 5px;
            border-left: 4px solid #2196F3;
            margin-top: 20px;
            font-size: 14px;
            color: #333;
        }
        .info strong {
            color: #2196F3;
        }
        .toggle-password {
            cursor: pointer;
            color: #667eea;
            font-size: 12px;
            margin-left: 10px;
            user-select: none;
        }
    </style>
</head>
<body>
    <div class="container">
        <h1>🔐 Password Hash Generator</h1>
        <p class="subtitle">Generate password hash untuk Laravel/PHP menggunakan bcrypt</p>
        
        <!-- Form Generate Hash -->
        <form method="POST">
            <input type="hidden" name="action" value="generate">
            <div class="form-group">
                <label>
                    Password yang ingin di-hash:
                    <span class="toggle-password" onclick="togglePassword()">👁️ Tampilkan</span>
                </label>
                <input type="password" name="password" id="password" required 
                       placeholder="Masukkan password...">
            </div>
            
            <button type="submit" class="btn">Generate Hash</button>
        </form>

        <div class="separator">
            <span>ATAU</span>
        </div>

        <!-- Form Analyze Hash -->
        <form method="POST">
            <input type="hidden" name="action" value="analyze">
            <h2 style="margin-bottom: 20px; font-size: 20px; color: #333;">🔍 Analyze Hash (Tanpa Password)</h2>
            
            <div class="form-group">
                <label>Hash untuk dianalisis:</label>
                <textarea name="analyze_hash" required 
                          placeholder="Paste hash bcrypt di sini...&#10;Contoh: $2y$10$abcdefghijklmnopqrstuvwxyz"></textarea>
            </div>
            
            <button type="submit" class="btn btn-verify">Analyze Hash</button>
        </form>

        <div class="separator">
            <span>ATAU</span>
        </div>

        <!-- Form Verify Hash -->
        <form method="POST">
            <input type="hidden" name="action" value="verify">
            <h2 style="margin-bottom: 20px; font-size: 20px; color: #333;">🔍 Verify Password Hash</h2>
            
            <div class="form-group">
                <label>
                    Password untuk diverifikasi:
                    <span class="toggle-password" onclick="togglePassword2()">👁️ Tampilkan</span>
                </label>
                <input type="password" name="verify_password" id="verify_password" required 
                       placeholder="Masukkan password...">
            </div>
            
            <div class="form-group">
                <label>Hash yang ingin diverifikasi:</label>
                <textarea name="verify_hash" required 
                          placeholder="Paste hash bcrypt di sini...&#10;Contoh: $2y$10$abcdefghijklmnopqrstuvwxyz"></textarea>
            </div>
            
            <button type="submit" class="btn btn-verify">Verify Hash</button>
        </form>

        <?php
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $action = $_POST['action'] ?? 'generate';
            
            // Analyze Hash (Tanpa Password)
            if ($action === 'analyze' && !empty($_POST['analyze_hash'])) {
                $hash = trim($_POST['analyze_hash']);
                
                echo '<div class="result">';
                echo '<h3>📊 Analisis Hash</h3>';
                
                echo '<p><strong>Hash:</strong></p>';
                echo '<div class="hash-output">' . htmlspecialchars($hash) . '</div>';
                
                // Analisis hash
                $hashInfo = [];
                $hashInfo['Panjang'] = strlen($hash) . ' karakter';
                
                // Deteksi algoritma
                if (substr($hash, 0, 4) === '$2y$') {
                    $hashInfo['Algoritma'] = 'bcrypt (PHP/Laravel)';
                    $parts = explode('$', $hash);
                    if (count($parts) >= 4) {
                        $hashInfo['Cost'] = isset($parts[2]) ? $parts[2] : 'unknown';
                        $hashInfo['Salt'] = isset($parts[3]) ? substr($parts[3], 0, 22) : 'unknown';
                    }
                } elseif (substr($hash, 0, 4) === '$2a$' || substr($hash, 0, 4) === '$2b$') {
                    $hashInfo['Algoritma'] = 'bcrypt';
                } elseif (substr($hash, 0, 3) === '$6$') {
                    $hashInfo['Algoritma'] = 'SHA-512';
                } elseif (substr($hash, 0, 3) === '$5$') {
                    $hashInfo['Algoritma'] = 'SHA-256';
                } elseif (strlen($hash) === 32 && ctype_xdigit($hash)) {
                    $hashInfo['Algoritma'] = 'MD5 (tidak aman)';
                } elseif (strlen($hash) === 40 && ctype_xdigit($hash)) {
                    $hashInfo['Algoritma'] = 'SHA-1 (tidak aman)';
                } elseif (strlen($hash) === 64 && ctype_xdigit($hash)) {
                    $hashInfo['Algoritma'] = 'SHA-256';
                } else {
                    $hashInfo['Algoritma'] = 'Unknown/Custom';
                }
                
                $hashInfo['Format'] = substr($hash, 0, 4);
                $hashInfo['Status'] = (substr($hash, 0, 4) === '$2y$' || substr($hash, 0, 4) === '$2a$' || substr($hash, 0, 4) === '$2b$') ? '✓ Aman untuk produksi' : '⚠️ Perlu verifikasi';
                
                echo '<table style="width:100%; margin-top:15px; border-collapse: collapse;">';
                foreach ($hashInfo as $key => $value) {
                    echo '<tr style="border-bottom: 1px solid #eee;">';
                    echo '<td style="padding:8px; font-weight:600; width:150px;">' . $key . ':</td>';
                    echo '<td style="padding:8px;">' . htmlspecialchars($value) . '</td>';
                    echo '</tr>';
                }
                echo '</table>';
                
                echo '<div class="info" style="margin-top:20px;">';
                echo '<strong>⚠️ Catatan Keamanan:</strong><br>';
                echo '• Bcrypt hash <strong>TIDAK BISA</strong> di-decrypt (one-way hashing)<br>';
                echo '• Hash yang sama dari password yang sama akan menghasilkan output berbeda (salt unik)<br>';
                echo '• Untuk verifikasi password, gunakan form "Verify Password Hash" di atas';
                echo '</div>';
                
                echo '</div>';
            }
            
            // Generate Hash
            if ($action === 'generate' && !empty($_POST['password'])) {
                $password = $_POST['password'];
                
                // Generate hash menggunakan bcrypt (default Laravel)
                $hashed = password_hash($password, PASSWORD_BCRYPT, ['cost' => 10]);
                
                // Verifikasi
                $isValid = password_verify($password, $hashed);
                
                echo '<div class="result">';
                echo '<h3>✓ Hash Berhasil Dibuat!</h3>';
                
                echo '<p><strong>Password Asli:</strong></p>';
                echo '<div class="hash-output">' . htmlspecialchars($password) . '</div>';
                
                echo '<p><strong>Password Hash:</strong></p>';
                echo '<div class="hash-output" id="hashResult">' . htmlspecialchars($hashed) . '</div>';
                
                echo '<button class="copy-btn" onclick="copyHash()">📋 Copy Hash</button>';
                
                echo '<p style="margin-top:15px; font-size:13px; color:#666;">';
                echo 'Panjang: ' . strlen($hashed) . ' karakter | ';
                echo 'Algoritma: bcrypt | ';
                echo 'Verifikasi: ' . ($isValid ? '✓ Valid' : '✗ Invalid');
                echo '</p>';
                echo '</div>';
            }
            
            // Verify Hash
            if ($action === 'verify' && !empty($_POST['verify_password']) && !empty($_POST['verify_hash'])) {
                $password = $_POST['verify_password'];
                $hash = trim($_POST['verify_hash']);
                
                // Verifikasi password dengan hash
                $isMatch = password_verify($password, $hash);
                
                if ($isMatch) {
                    echo '<div class="result result-success">';
                    echo '<h3>✓ Password COCOK!</h3>';
                    echo '<p style="color:#28a745; font-weight:600; margin-top:10px;">';
                    echo '✓ Password yang dimasukkan sesuai dengan hash tersebut.';
                    echo '</p>';
                } else {
                    echo '<div class="result result-error">';
                    echo '<h3>✗ Password TIDAK COCOK!</h3>';
                    echo '<p style="color:#dc3545; font-weight:600; margin-top:10px;">';
                    echo '✗ Password yang dimasukkan tidak sesuai dengan hash tersebut.';
                    echo '</p>';
                }
                
                echo '<p style="margin-top:15px;"><strong>Password:</strong></p>';
                echo '<div class="hash-output">' . htmlspecialchars($password) . '</div>';
                
                echo '<p><strong>Hash:</strong></p>';
                echo '<div class="hash-output">' . htmlspecialchars($hash) . '</div>';
                
                echo '<p style="margin-top:15px; font-size:13px; color:#666;">';
                echo 'Algoritma: ' . (substr($hash, 0, 4) === '$2y$' ? 'bcrypt' : 'unknown') . ' | ';
                echo 'Panjang hash: ' . strlen($hash) . ' karakter';
                echo '</p>';
                echo '</div>';
            }
        }
        ?>

        <div class="info">
            <strong>ℹ️ Informasi:</strong><br>
            • Hash ini menggunakan algoritma <code>bcrypt</code> yang merupakan standar Laravel<br>
            • Cost factor: 10 (balance antara security dan performance)<br>
            • Hash akan berbeda setiap kali meski password sama (karena salt otomatis)<br>
            • Untuk update password di database, copy hash dan gunakan di query SQL atau Laravel
        </div>
    </div>

    <script>
        function togglePassword() {
            const input = document.getElementById('password');
            if (input.type === 'password') {
                input.type = 'text';
            } else {
                input.type = 'password';
            }
        }
togglePassword2() {
            const input = document.getElementById('verify_password');
            if (input.type === 'password') {
                input.type = 'text';
            } else {
                input.type = 'password';
            }
        }

        function copyHash() {
            const hashText = document.getElementById('hashResult').textContent;
            navigator.clipboard.writeText(hashText).then(function() {
                const btn = event.target;
                const originalText = btn.textContent;
                btn.textContent = '✓ Copied!';
                btn.style.background = '#218838';
                setTimeout(function() {
                    btn.textContent = originalText;
                    btn.style.background = '#28a745';
                }, 2000);
            });
        }
    </script>
</body>
</html>