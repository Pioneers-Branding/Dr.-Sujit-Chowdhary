<!-- Footer -->
<footer class="footer">
    <div class="container">
        <div class="footer-grid">
            <div class="footer-brand">
                <img src="<?php echo $path_prefix; ?>assets/images/logo.png" alt="Dr. Sujit Chowdhary Logo" class="footer-logo">
                <p>Dedicated to providing world-class paediatric surgical & urological care with compassion and precision.</p>
                <div class="footer-socials">
                    <a href="#"><i class="fab fa-facebook-f"></i></a>
                    <a href="#"><i class="fab fa-twitter"></i></a>
                    <a href="#"><i class="fab fa-youtube"></i></a>
                    <a href="#"><i class="fab fa-linkedin-in"></i></a>
                </div>
            </div>
            
            <div class="footer-links">
                <h4>Quick Links</h4>
                <ul>
                    <li><a href="<?php echo $path_prefix; ?>index.php">Home</a></li>
                    <li><a href="<?php echo $path_prefix; ?>about.php">About Dr. Chowdhary</a></li>
                    <li><a href="<?php echo $path_prefix; ?>services.php">All Services</a></li>
                    <li><a href="<?php echo $path_prefix; ?>contact.php">Contact Us</a></li>
                    <li><a href="<?php echo $path_prefix; ?>privacy-policy.php">Privacy Policy</a></li>
                </ul>
            </div>

            <div class="footer-links">
                <h4>Our Services</h4>
                <ul>
                    <li><a href="<?php echo $path_prefix; ?>service/uti.php">Urinary Tract Infection</a></li>
                    <li><a href="<?php echo $path_prefix; ?>service/hydronephrosis.php">Hydronephrosis</a></li>
                    <li><a href="<?php echo $path_prefix; ?>service/paediatric-gi.php">Paediatric GI Surgery</a></li>
                    <li><a href="<?php echo $path_prefix; ?>service/neuropathic-bladder.php">Neuropathic Bladder</a></li>
                    <li><a href="<?php echo $path_prefix; ?>service/pujo.php">PUJO Treatment</a></li>
                    <li><a href="<?php echo $path_prefix; ?>service/puv.php">PUV Treatment</a></li>
                    <li><a href="<?php echo $path_prefix; ?>service/pediatric-robotic-surgery.php">Robotic Surgery</a></li>
                    <li><a href="<?php echo $path_prefix; ?>service/hypospadias.php">Hypospadias Surgery</a></li>
                </ul>
            </div>
            
            <div class="footer-contact">
                <h4>Contact Info</h4>
                <p><i class="fas fa-map-marker-alt"></i> D6, Club, 2, opposite Vasant Vihar, Vasant Vihar, New Delhi, Delhi 110057</p>
                <p><i class="fas fa-phone"></i> 98732 06761</p>
                <p><i class="fas fa-envelope"></i> sujitchowdhary@hotmail.com</p>
                <p><i class="fas fa-clock"></i> 24 Hours</p>
            </div>
        </div>
        
        <div class="footer-bottom">
            <p>&copy; <?php echo date('Y'); ?> Dr. Sujit Chowdhary. All Rights Reserved. Dedicated to Excellence in Pediatric Care. | <a href="<?php echo $path_prefix; ?>privacy-policy.php" style="color: rgba(255,255,255,0.75); text-decoration: underline;">Privacy Policy (DPDP Act)</a></p>
        </div>
    </div>
</footer>

<!-- DPDP Cookie & Privacy Notice Banner -->
<div id="dpdp-cookie-banner" class="dpdp-cookie-banner" style="display:none;" role="dialog" aria-live="polite" aria-label="Privacy and Cookie Consent">
    <div class="dpdp-banner-inner">
        <div class="dpdp-banner-content">
            <div class="dpdp-banner-icon">
                <i class="fas fa-shield-alt"></i>
            </div>
            <div class="dpdp-banner-text">
                <span class="dpdp-banner-title">DPDP Privacy & Cookie Notice</span>
                <p>We process personal data in compliance with India's <strong>Digital Personal Data Protection (DPDP) Act, 2023</strong> to deliver secure medical consultations and healthcare communication. We do not track or profile children. View our <a href="<?php echo $path_prefix; ?>privacy-policy.php" class="dpdp-banner-link">Privacy Policy</a>.</p>
            </div>
        </div>
        <div class="dpdp-banner-actions">
            <button type="button" id="dpdp-btn-accept" class="dpdp-btn-accept">Accept All</button>
            <button type="button" id="dpdp-btn-essential" class="dpdp-btn-essential">Essential Only</button>
        </div>
    </div>
</div>

<style>
.dpdp-cookie-banner {
    position: fixed;
    bottom: 20px;
    left: 50%;
    transform: translateX(-50%);
    width: calc(100% - 32px);
    max-width: 980px;
    background: #0c2340;
    color: #ffffff;
    border-radius: 16px;
    box-shadow: 0 12px 40px rgba(0, 0, 0, 0.35);
    border: 1px solid rgba(255, 255, 255, 0.12);
    padding: 16px 22px;
    z-index: 999999;
    font-family: 'Inter', -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif;
    animation: dpdpSlideUp 0.35s ease-out forwards;
}

@keyframes dpdpSlideUp {
    from { opacity: 0; transform: translate(-50%, 25px); }
    to { opacity: 1; transform: translate(-50%, 0); }
}

.dpdp-banner-inner {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 20px;
}

.dpdp-banner-content {
    display: flex;
    align-items: center;
    gap: 16px;
    flex: 1;
}

.dpdp-banner-icon {
    width: 44px;
    height: 44px;
    background: rgba(14, 165, 233, 0.18);
    color: #38bdf8;
    border-radius: 12px;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 1.25rem;
    flex-shrink: 0;
}

.dpdp-banner-title {
    display: block;
    font-size: 0.95rem;
    font-weight: 700;
    color: #ffffff;
    margin-bottom: 3px;
    font-family: 'Outfit', sans-serif;
}

.dpdp-banner-text p {
    margin: 0;
    font-size: 0.84rem;
    color: #cbd5e1;
    line-height: 1.45;
}

.dpdp-banner-link {
    color: #38bdf8;
    text-decoration: underline;
    font-weight: 600;
}

.dpdp-banner-link:hover {
    color: #7dd3fc;
}

.dpdp-banner-actions {
    display: flex;
    align-items: center;
    gap: 10px;
    flex-shrink: 0;
}

.dpdp-btn-accept {
    background: var(--secondary-teal, #0284c7);
    color: #ffffff;
    border: none;
    padding: 9px 20px;
    border-radius: 8px;
    font-size: 0.85rem;
    font-weight: 700;
    cursor: pointer;
    transition: all 0.2s ease;
    white-space: nowrap;
}

.dpdp-btn-accept:hover {
    background: #0369a1;
    transform: translateY(-1px);
    box-shadow: 0 4px 12px rgba(2, 132, 199, 0.35);
}

.dpdp-btn-essential {
    background: transparent;
    color: #94a3b8;
    border: 1px solid #475569;
    padding: 9px 16px;
    border-radius: 8px;
    font-size: 0.85rem;
    font-weight: 600;
    cursor: pointer;
    transition: all 0.2s ease;
    white-space: nowrap;
}

.dpdp-btn-essential:hover {
    color: #ffffff;
    border-color: #94a3b8;
    background: rgba(255, 255, 255, 0.05);
}

@media (max-width: 820px) {
    .dpdp-cookie-banner {
        bottom: 12px;
        padding: 14px 16px;
        width: calc(100% - 24px);
    }
    .dpdp-banner-inner {
        flex-direction: column;
        align-items: flex-start;
        gap: 14px;
    }
    .dpdp-banner-actions {
        width: 100%;
        display: flex;
        gap: 10px;
    }
    .dpdp-btn-accept, .dpdp-btn-essential {
        flex: 1;
        text-align: center;
        padding: 10px 0;
    }
    .dpdp-banner-icon {
        display: none;
    }
}
</style>

<script>
(function() {
    var banner = document.getElementById('dpdp-cookie-banner');
    if (!banner) return;
    try {
        var consent = localStorage.getItem('dpdp_consent_status');
        if (!consent) {
            setTimeout(function() {
                banner.style.display = 'block';
            }, 600);
        }
    } catch(e) {
        banner.style.display = 'block';
    }

    var acceptBtn = document.getElementById('dpdp-btn-accept');
    var essentialBtn = document.getElementById('dpdp-btn-essential');

    function closeBanner(status) {
        try {
            localStorage.setItem('dpdp_consent_status', status);
            localStorage.setItem('dpdp_consent_timestamp', new Date().toISOString());
        } catch(e) {}
        banner.style.transition = 'opacity 0.3s ease, transform 0.3s ease';
        banner.style.opacity = '0';
        banner.style.transform = 'translate(-50%, 20px)';
        setTimeout(function() {
            banner.style.display = 'none';
        }, 300);
    }

    if (acceptBtn) {
        acceptBtn.addEventListener('click', function() {
            closeBanner('accepted');
        });
    }

    if (essentialBtn) {
        essentialBtn.addEventListener('click', function() {
            closeBanner('essential');
        });
    }
})();
</script>

<!-- Scripts -->
<?php $js_version = file_exists(__DIR__ . '/../js/script.js') ? filemtime(__DIR__ . '/../js/script.js') : time(); ?>
<script src="<?php echo $path_prefix; ?>js/script.js?v=<?php echo $js_version; ?>"></script>

