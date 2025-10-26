<?php
/**
 * Contact Page
 * File: pages/contact.php
 */

$page_title = 'Kontak - PT Haraka Multi Faedah';
$page_description = 'Hubungi PT Haraka Multi Faedah - Tim kami siap membantu Anda.';

require_once '../config/environment.php';
require_once '../includes/header.php';
require_once '../config/db.php';
require_once '../includes/validation.php';

$message = '';
$message_type = '';

// Process contact form
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    try {
        $full_name = sanitize_input($_POST['full_name'] ?? '');
        $company_name = sanitize_input($_POST['company_name'] ?? '');
        $email = sanitize_input($_POST['email'] ?? '');
        $phone = sanitize_input($_POST['phone'] ?? '');
        $subject = sanitize_input($_POST['subject'] ?? '');
        $message_text = sanitize_input($_POST['message'] ?? '');
        
        // Validate required fields
        $errors = [];
        if (empty($full_name)) $errors[] = 'Nama lengkap wajib diisi.';
        if (empty($email)) $errors[] = 'Email wajib diisi.';
        if (empty($subject)) $errors[] = 'Subjek wajib diisi.';
        if (empty($message_text)) $errors[] = 'Pesan wajib diisi.';
        
        if (!empty($email) && !validate_email($email)) {
            $errors[] = 'Format email tidak valid.';
        }
        
        if (empty($errors)) {
            // Save to leads table
            $sql = "INSERT INTO leads (full_name, company_name, email, phone, service_interest, message) 
                    VALUES (?, ?, ?, ?, ?, ?)";
            $stmt = executeQuery($sql, [
                $full_name, $company_name, $email, $phone, $subject, $message_text
            ]);
            
            if ($stmt->rowCount() > 0) {
                $message = 'Terima kasih! Pesan Anda berhasil dikirim. Tim kami akan merespons dalam 1x24 jam.';
                $message_type = 'success';
                $_POST = [];
            }
        } else {
            $message = implode('<br>', $errors);
            $message_type = 'error';
        }
    } catch (Exception $e) {
        $message = 'Terjadi kesalahan sistem. Silakan coba lagi.';
        $message_type = 'error';
        log_activity("Contact form error: " . $e->getMessage(), 'ERROR');
    }
}
?>

<!-- Contact Hero Section -->
<section class="hero" style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);">
    <div class="container">
        <div class="hero-content">
            <h1>Hubungi Kami</h1>
            <p>Tim PT Haraka Multi Faedah siap membantu menjawab pertanyaan Anda</p>
        </div>
    </div>
</section>

<!-- Contact Content -->
<section class="contact-section" style="padding: 80px 0;">
    <div class="container">
        <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 4rem;">
            
            <!-- Contact Information -->
            <div class="contact-info">
                <h2>Informasi Kontak</h2>
                <p style="font-size: 1.1rem; margin-bottom: 2rem; color: #666;">
                    Jangan ragu untuk menghubungi kami melalui berbagai channel yang tersedia. 
                    Kami siap membantu kebutuhan Anda.
                </p>
                
                <div class="contact-methods" style="display: grid; gap: 1.5rem;">
                    <div class="contact-method" style="display: flex; align-items: flex-start; gap: 1rem;">
                        <div style="background: #667eea; color: white; padding: 1rem; border-radius: 10px; font-size: 1.5rem;">
                            📧
                        </div>
                        <div>
                            <h4 style="margin-bottom: 0.5rem;">Email</h4>
                            <p style="color: #666; margin: 0;">info@harakamultifaedah.com</p>
                            <p style="color: #666; margin: 0;">sales@harakamultifaedah.com</p>
                        </div>
                    </div>
                    
                    <div class="contact-method" style="display: flex; align-items: flex-start; gap: 1rem;">
                        <div style="background: #28a745; color: white; padding: 1rem; border-radius: 10px; font-size: 1.5rem;">
                            📞
                        </div>
                        <div>
                            <h4 style="margin-bottom: 0.5rem;">Telepon/WhatsApp</h4>
                            <p style="color: #666; margin: 0;">+62 21 1234 5678 (Office)</p>
                            <p style="color: #666; margin: 0;">+62 812 3456 7890 (WhatsApp)</p>
                        </div>
                    </div>
                    
                    <div class="contact-method" style="display: flex; align-items: flex-start; gap: 1rem;">
                        <div style="background: #f093fb; color: white; padding: 1rem; border-radius: 10px; font-size: 1.5rem;">
                            📍
                        </div>
                        <div>
                            <h4 style="margin-bottom: 0.5rem;">Alamat Kantor</h4>
                            <p style="color: #666; margin: 0;">
                                Jl. Sudirman No. 123<br>
                                Jakarta Selatan 12190<br>
                                Indonesia
                            </p>
                        </div>
                    </div>
                    
                    <div class="contact-method" style="display: flex; align-items: flex-start; gap: 1rem;">
                        <div style="background: #ffc107; color: white; padding: 1rem; border-radius: 10px; font-size: 1.5rem;">
                            🕒
                        </div>
                        <div>
                            <h4 style="margin-bottom: 0.5rem;">Jam Operasional</h4>
                            <p style="color: #666; margin: 0;">Senin - Jumat: 08:00 - 17:00 WIB</p>
                            <p style="color: #666; margin: 0;">Sabtu: 08:00 - 12:00 WIB</p>
                        </div>
                    </div>
                </div>
            </div>
            
            <!-- Contact Form -->
            <div class="contact-form">
                <div class="lead-form">
                    <h3>Kirim Pesan</h3>
                    <p style="color: #666; margin-bottom: 2rem;">Isi form berikut dan kami akan segera merespons</p>
                    
                    <?php if ($message): ?>
                        <div class="alert alert-<?php echo $message_type; ?>">
                            <?php echo $message; ?>
                        </div>
                    <?php endif; ?>
                    
                    <form method="POST" action="" id="contactForm">
                        <div class="form-group">
                            <label for="full_name">Nama Lengkap *</label>
                            <input type="text" id="full_name" name="full_name" class="form-control" 
                                   value="<?php echo htmlspecialchars($_POST['full_name'] ?? ''); ?>" required>
                        </div>
                        
                        <div class="form-group">
                            <label for="company_name">Nama Perusahaan</label>
                            <input type="text" id="company_name" name="company_name" class="form-control"
                                   value="<?php echo htmlspecialchars($_POST['company_name'] ?? ''); ?>">
                        </div>
                        
                        <div class="form-group">
                            <label for="email">Email *</label>
                            <input type="email" id="email" name="email" class="form-control"
                                   value="<?php echo htmlspecialchars($_POST['email'] ?? ''); ?>" required>
                        </div>
                        
                        <div class="form-group">
                            <label for="phone">Nomor Telepon</label>
                            <input type="tel" id="phone" name="phone" class="form-control"
                                   value="<?php echo htmlspecialchars($_POST['phone'] ?? ''); ?>">
                        </div>
                        
                        <div class="form-group">
                            <label for="subject">Subjek *</label>
                            <select id="subject" name="subject" class="form-control" required>
                                <option value="">Pilih Subjek</option>
                                <option value="Informasi Produk" <?php echo ($_POST['subject'] ?? '') === 'Informasi Produk' ? 'selected' : ''; ?>>Informasi Produk</option>
                                <option value="Kerjasama Bisnis" <?php echo ($_POST['subject'] ?? '') === 'Kerjasama Bisnis' ? 'selected' : ''; ?>>Kerjasama Bisnis</option>
                                <option value="Keluhan Pelanggan" <?php echo ($_POST['subject'] ?? '') === 'Keluhan Pelanggan' ? 'selected' : ''; ?>>Keluhan Pelanggan</option>
                                <option value="Lainnya" <?php echo ($_POST['subject'] ?? '') === 'Lainnya' ? 'selected' : ''; ?>>Lainnya</option>
                            </select>
                        </div>
                        
                        <div class="form-group">
                            <label for="message">Pesan *</label>
                            <textarea id="message" name="message" class="form-control" rows="5" 
                                      placeholder="Jelaskan kebutuhan atau pertanyaan Anda secara detail..." required><?php echo htmlspecialchars($_POST['message'] ?? ''); ?></textarea>
                        </div>
                        
                        <button type="submit" class="btn btn-block">Kirim Pesan</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Map Section -->
<section class="map-section" style="background: #f8f9fa; padding: 60px 0;">
    <div class="container">
        <div class="section-header">
            <h2>Lokasi Kantor Kami</h2>
            <p>Kunjungi kantor kami untuk diskusi langsung</p>
        </div>
        
        <div class="map-placeholder" style="background: #e9ecef; height: 400px; border-radius: 15px; display: flex; align-items: center; justify-content: center; margin-top: 2rem;">
            <div style="text-align: center; color: #666;">
                <div style="font-size: 3rem; margin-bottom: 1rem;">🗺️</div>
                <h3>Peta Lokasi</h3>
                <p>Jl. Sudirman No. 123, Jakarta Selatan</p>
                <button class="btn" style="margin-top: 1rem;" onclick="alert('Fitur maps akan diintegrasikan')">Buka di Google Maps</button>
            </div>
        </div>
    </div>
</section>

<?php
require_once '../includes/footer.php';
?>