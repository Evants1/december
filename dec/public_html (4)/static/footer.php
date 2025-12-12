<footer>
    <div class="container">
        <div class="footer-grid">
            <div class="footer-info">
                <div class="footer-logo">PDFEase</div>
                <p style="font-size: 0.9em; color: #ccc;">The secure, free, and AI-powered platform for effortless PDF management and editing on any device.</p>
                
                <div class="social-links">
                    <a href="#" aria-label="PDFEase on Twitter" class="social-icon"></a>
                    <a href="#" aria-label="PDFEase on LinkedIn" class="social-icon"></a>
                    <a href="#" aria-label="PDFEase on YouTube" class="social-icon"></a>
                </div>
            </div>
            
            <div>
                <h4>Tools & Services</h4>
                <ul>
                    <li><a href="#features">PDF Editor (Free)</a></li>
                    <li><a href="#ai-features">AI Chat & Summary</a></li>
                    <li><a href="#">PDF Merger & Splitter</a></li>
                    <li><a href="#">PDF Compressor</a></li>
                    <li><a href="#downloads">Desktop/Mobile App</a></li>
                </ul>
            </div>
            
            <div>
                <h4>Company</h4>
                <ul>
                    <li><a href="#mission">Our Story & Mission</a></li>
                    <li><a href="#articles">Blog & Tutorials</a></li>
                    <li><a href="#contact">Contact Support</a></li>
                    <li><a href="#">Careers</a></li>
                    <li><a href="#metrics">Stats & Metrics</a></li>
                </ul>
            </div>
            
            <div>
                <h4>Legal & Help</h4>
                <ul>
                    <li><a href="#">Privacy Policy</a></li>
                    <li><a href="#">Security & Trust</a></li>
                    <li><a href="#">Terms of Use</a></li>
                    <li><a href="#">GDPR Compliance</a></li>
                </ul>
            </div>
        </div>
        
        <div class="footer-bottom">
            <div class="footer-disclaimer">
                <p>PDFEase simplifies PDF workflows for millions globally. All files are processed securely and automatically deleted after use.</p>
            </div>
            &copy; 2025 PDFEase. All rights reserved.
        </div>
    </div>
    
<script>
    document.addEventListener('DOMContentLoaded', () => {
        const toggleButton = document.querySelector('.menu-toggle');
        const navLinks = document.querySelector('.nav-links');
        const header = document.querySelector('header');

        if (toggleButton && navLinks && header) {
            toggleButton.addEventListener('click', () => {
                const isExpanded = toggleButton.getAttribute('aria-expanded') === 'true' || false;
                
                // Toggle the button state (for the hamburger -> X animation)
                toggleButton.classList.toggle('is-active');
                toggleButton.setAttribute('aria-expanded', !isExpanded);

                // Toggle the header class (to show/hide the menu via CSS)
                header.classList.toggle('header-open');
            });
        }
    });
</script>


</footer>