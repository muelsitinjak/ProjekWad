<?php
/**
 * About Page - PT Haraka Multi Faedah
 * File: pages/about.php
 */

$page_title = 'Tentang Kami - PT Haraka Multi Faedah';
$page_description = 'Tentang PT Haraka Multi Faedah - Perusahaan terpercaya dalam penyediaan produk kecantikan berkualitas.';

require_once '../config/environment.php';
require_once '../includes/header.php';
?>

<!-- About Hero Section -->
<section class="hero" style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);">
    <div class="container">
        <div class="hero-content">
            <h1>Tentang PT Haraka Multi Faedah</h1>
            <p>Perusahaan terpercaya dalam penyediaan produk kecantikan berkualitas sejak 2024</p>
        </div>
    </div>
</section>

<!-- About Content -->
<section class="about-section" style="padding: 80px 0;">
    <div class="container">
        <div class="about-content" style="display: grid; grid-template-columns: 1fr 1fr; gap: 4rem; align-items: center;">
            <div class="about-text">
                <h2>Visi & Misi Perusahaan</h2>
                <p style="font-size: 1.1rem; line-height: 1.8; margin-bottom: 2rem;">
                    PT Haraka Multi Faedah hadir untuk memenuhi kebutuhan produk kecantikan berkualitas 
                    dengan harga terjangkau. Kami berkomitmen memberikan yang terbaik untuk konsumen 
                    dengan produk-produk teruji dan aman digunakan.
                </p>
                
                <div class="mission-vision" style="display: grid; gap: 2rem;">
                    <div class="mission">
                        <h3 style="color: #667eea;">🏆 Visi</h3>
                        <p>Menjadi perusahaan penyedia produk kecantikan terdepan yang dipercaya oleh masyarakat Indonesia dengan kualitas terbaik dan harga terjangkau.</p>
                    </div>
                    
                    <div class="vision">
                        <h3 style="color: #667eea;">🎯 Misi</h3>
                        <p>Menyediakan produk kecantikan berkualitas tinggi, memberikan pelayanan terbaik kepada konsumen, dan terus berinovasi dalam pengembangan produk.</p>
                    </div>
                </div>
            </div>
            
            <div class="about-image" style="text-align: center;">
                <div style="background: #f8f9fa; padding: 3rem; border-radius: 15px; box-shadow: 0 10px 30px rgba(0,0,0,0.1);">
                    <div style="font-size: 4rem; margin-bottom: 1rem;">💄</div>
                    <h3>Produk Berkualitas</h3>
                    <p>Terjamin kualitas dan keamanannya</p>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Products Showcase -->
<section class="products-showcase" style="background: #f8f9fa; padding: 80px 0;">
    <div class="container">
        <div class="section-header">
            <h2>Produk Unggulan Kami</h2>
            <p>Berbagai pilihan produk kecantikan dengan kualitas terbaik</p>
        </div>
        
        <div class="products-mini-grid" style="display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 1.5rem; margin-top: 3rem;">
            <div style="background: white; padding: 1.5rem; border-radius: 10px; text-align: center; box-shadow: 0 5px 15px rgba(0,0,0,0.1);">
                <div style="font-size: 2rem; margin-bottom: 1rem;">🌟</div>
                <h4>Nature Reaction</h4>
                <p style="color: #667eea; font-weight: 600;">Rp 137.000</p>
            </div>
            
            <div style="background: white; padding: 1.5rem; border-radius: 10px; text-align: center; box-shadow: 0 5px 15px rgba(0,0,0,0.1);">
                <div style="font-size: 2rem; margin-bottom: 1rem;">🐫</div>
                <h4>The Camels</h4>
                <p style="color: #667eea; font-weight: 600;">Rp 149.000</p>
            </div>
            
            <div style="background: white; padding: 1.5rem; border-radius: 10px; text-align: center; box-shadow: 0 5px 15px rgba(0,0,0,0.1);">
                <div style="font-size: 2rem; margin-bottom: 1rem;">⭐</div>
                <h4>Satel</h4>
                <p style="color: #667eea; font-weight: 600;">Rp 99.000</p>
            </div>
            
            <div style="background: white; padding: 1.5rem; border-radius: 10px; text-align: center; box-shadow: 0 5px 15px rgba(0,0,0,0.1);">
                <div style="font-size: 2rem; margin-bottom: 1rem;">💖</div>
                <h4>Influence Lovable</h4>
                <p style="color: #667eea; font-weight: 600;">Rp 147.000</p>
            </div>
        </div>
        
        <div style="text-align: center; margin-top: 3rem;">
            <a href="products.php" class="btn">Lihat Semua Produk</a>
        </div>
    </div>
</section>

<!-- Why Choose Us -->
<section class="why-choose" style="padding: 80px 0;">
    <div class="container">
        <div class="section-header">
            <h2>Mengapa Memilih Kami?</h2>
            <p>Keunggulan yang membuat kami berbeda</p>
        </div>
        
        <div class="features-grid" style="display: grid; grid-template-columns: repeat(auto-fit, minmax(250px, 1fr)); gap: 2rem; margin-top: 3rem;">
            <div class="feature-card">
                <div class="feature-icon">✅</div>
                <h3>Kualitas Terjamin</h3>
                <p>Produk dengan bahan berkualitas tinggi dan teruji keamanannya</p>
            </div>
            
            <div class="feature-card">
                <div class="feature-icon">💰</div>
                <h3>Harga Terjangkau</h3>
                <p>Harga kompetitif dengan kualitas premium</p>
            </div>
            
            <div class="feature-card">
                <div class="feature-icon">🚚</div>
                <h3>Pengiriman Cepat</h3>
                <p>Proses pengiriman cepat ke seluruh Indonesia</p>
            </div>
            
            <div class="feature-card">
                <div class="feature-icon">💬</div>
                <h3>Customer Support</h3>
                <p>Tim support siap membantu 24/7</p>
            </div>
        </div>
    </div>
</section>

<!-- CTA Section -->
<section class="cta-section" style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); color: white; padding: 60px 0; text-align: center;">
    <div class="container">
        <h2 style="color: white; margin-bottom: 1rem;">Tertarik dengan Produk Kami?</h2>
        <p style="font-size: 1.2rem; margin-bottom: 2rem; opacity: 0.9;">
            Pesan sekarang dan dapatkan produk kecantikan terbaik dari PT Haraka Multi Faedah
        </p>
        <a href="products.php" class="btn" style="background: white; color: #667eea;">Lihat Produk</a>
        <a href="contact.php" class="btn" style="background: transparent; border: 2px solid white; color: white; margin-left: 1rem;">Hubungi Kami</a>
    </div>
</section>

<?php
require_once '../includes/footer.php';
?>