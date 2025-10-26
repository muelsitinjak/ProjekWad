<?php
/**
 * Services Page - B2B Solutions
 * File: pages/services.php
 */

$page_title = 'Layanan B2B - PT Haraka Multi Faedah';
$page_description = 'Layanan B2B Solutions - Partner terpercaya untuk kebutuhan bisnis Anda.';

require_once '../config/environment.php';
require_once '../includes/header.php';
?>

<!-- Services Hero Section -->
<section class="hero" style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);">
    <div class="container">
        <div class="hero-content">
            <h1>Layanan B2B Solutions</h1>
            <p>Partner terpercaya untuk transformasi dan pertumbuhan bisnis Anda</p>
        </div>
    </div>
</section>

<!-- Services Overview -->
<section class="services-overview" style="padding: 80px 0;">
    <div class="container">
        <div class="section-header">
            <h2>Layanan Profesional Kami</h2>
            <p>Solusi lengkap untuk berbagai kebutuhan bisnis Anda</p>
        </div>

        <div class="services-grid" style="display: grid; grid-template-columns: repeat(auto-fit, minmax(350px, 1fr)); gap: 2rem; margin-top: 3rem;">
            
            <!-- Service 1: Business Consulting -->
            <div class="service-card" style="background: white; padding: 2.5rem; border-radius: 15px; box-shadow: 0 10px 30px rgba(0,0,0,0.1); border-left: 5px solid #667eea;">
                <div style="font-size: 3rem; margin-bottom: 1.5rem;">💼</div>
                <h3>Konsultasi Bisnis</h3>
                <p style="color: #666; margin-bottom: 1.5rem;">Strategi bisnis yang tepat untuk pertumbuhan perusahaan Anda.</p>
                <ul style="list-style: none; margin-bottom: 2rem;">
                    <li style="padding: 0.5rem 0; border-bottom: 1px solid #f0f0f0;">✅ Business Strategy</li>
                    <li style="padding: 0.5rem 0; border-bottom: 1px solid #f0f0f0;">✅ Market Analysis</li>
                    <li style="padding: 0.5rem 0; border-bottom: 1px solid #f0f0f0;">✅ Operational Excellence</li>
                    <li style="padding: 0.5rem 0;">✅ Growth Planning</li>
                </ul>
            </div>

            <!-- Service 2: Digital Marketing -->
            <div class="service-card" style="background: white; padding: 2.5rem; border-radius: 15px; box-shadow: 0 10px 30px rgba(0,0,0,0.1); border-left: 5px solid #764ba2;">
                <div style="font-size: 3rem; margin-bottom: 1.5rem;">📈</div>
                <h3>Digital Marketing</h3>
                <p style="color: #666; margin-bottom: 1.5rem;">Tingkatkan visibility dan conversion bisnis Anda secara online.</p>
                <ul style="list-style: none; margin-bottom: 2rem;">
                    <li style="padding: 0.5rem 0; border-bottom: 1px solid #f0f0f0;">✅ SEO Optimization</li>
                    <li style="padding: 0.5rem 0; border-bottom: 1px solid #f0f0f0;">✅ Social Media Management</li>
                    <li style="padding: 0.5rem 0; border-bottom: 1px solid #f0f0f0;">✅ Content Marketing</li>
                    <li style="padding: 0.5rem 0;">✅ Performance Analytics</li>
                </ul>
            </div>

            <!-- Service 3: Technology Solutions -->
            <div class="service-card" style="background: white; padding: 2.5rem; border-radius: 15px; box-shadow: 0 10px 30px rgba(0,0,0,0.1); border-left: 5px solid #f093fb;">
                <div style="font-size: 3rem; margin-bottom: 1.5rem;">💻</div>
                <h3>Solusi Teknologi</h3>
                <p style="color: #666; margin-bottom: 1.5rem;">Implementasi teknologi untuk efisiensi bisnis.</p>
                <ul style="list-style: none; margin-bottom: 2rem;">
                    <li style="padding: 0.5rem 0; border-bottom: 1px solid #f0f0f0;">✅ Web Development</li>
                    <li style="padding: 0.5rem 0; border-bottom: 1px solid #f0f0f0;">✅ System Integration</li>
                    <li style="padding: 0.5rem 0; border-bottom: 1px solid #f0f0f0;">✅ Cloud Solutions</li>
                    <li style="padding: 0.5rem 0;">✅ IT Consulting</li>
                </ul>
            </div>

        </div>
    </div>
</section>

<!-- Process Section -->
<section class="process-section" style="background: #f8f9fa; padding: 80px 0;">
    <div class="container">
        <div class="section-header">
            <h2>Proses Kerja Kami</h2>
            <p>Metodologi terstruktur untuk hasil yang optimal</p>
        </div>

        <div class="process-steps" style="display: grid; grid-template-columns: repeat(auto-fit, minmax(250px, 1fr)); gap: 2rem; margin-top: 3rem;">
            
            <div class="process-step" style="text-align: center;">
                <div style="width: 80px; height: 80px; background: #667eea; color: white; border-radius: 50%; display: flex; align-items: center; justify-content: center; font-size: 1.5rem; font-weight: bold; margin: 0 auto 1rem;">1</div>
                <h4>Konsultasi Awal</h4>
                <p>Diskusi mendalam untuk memahami kebutuhan dan tujuan bisnis Anda</p>
            </div>

            <div class="process-step" style="text-align: center;">
                <div style="width: 80px; height: 80px; background: #764ba2; color: white; border-radius: 50%; display: flex; align-items: center; justify-content: center; font-size: 1.5rem; font-weight: bold; margin: 0 auto 1rem;">2</div>
                <h4>Analisis & Perencanaan</h4>
                <p>Analisis menyeluruh dan penyusunan rencana strategis</p>
            </div>

            <div class="process-step" style="text-align: center;">
                <div style="width: 80px; height: 80px; background: #f093fb; color: white; border-radius: 50%; display: flex; align-items: center; justify-content: center; font-size: 1.5rem; font-weight: bold; margin: 0 auto 1rem;">3</div>
                <h4>Implementasi</h4>
                <p>Eksekusi solusi dengan metodologi yang terstruktur</p>
            </div>

            <div class="process-step" style="text-align: center;">
                <div style="width: 80px; height: 80px; background: #28a745; color: white; border-radius: 50%; display: flex; align-items: center; justify-content: center; font-size: 1.5rem; font-weight: bold; margin: 0 auto 1rem;">4</div>
                <h4>Evaluasi & Support</h4>
                <p>Monitoring hasil dan dukungan berkelanjutan</p>
            </div>

        </div>
    </div>
</section>

<!-- CTA Section -->
<section class="services-cta" style="padding: 80px 0; text-align: center;">
    <div class="container">
        <h2 style="margin-bottom: 1rem;">Siap Mengembangkan Bisnis Anda?</h2>
        <p style="font-size: 1.2rem; margin-bottom: 2rem; color: #666;">
            Konsultasikan kebutuhan bisnis Anda dengan expert kami dan dapatkan solusi terbaik
        </p>
        <a href="contact.php" class="btn" style="margin-right: 1rem;">Hubungi Kami</a>
        <a href="../index.php" class="btn" style="background: transparent; border: 2px solid #667eea; color: #667eea;">Kembali ke Home</a>
    </div>
</section>

<?php
require_once '../includes/footer.php';
?>