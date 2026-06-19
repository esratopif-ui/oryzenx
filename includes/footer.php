<?php
// Footer file
?>
<footer class="site-footer bg-dark text-white py-5">
    <div class="container">
        <div class="row mb-5">
            <div class="col-md-3 mb-4">
                <h5><?php echo SITE_NAME; ?></h5>
                <p class="text-muted">Premium domain marketplace and services platform.</p>
            </div>
            <div class="col-md-3 mb-4">
                <h5>Quick Links</h5>
                <ul class="list-unstyled">
                    <li><a href="<?php echo route('search'); ?>" class="text-decoration-none text-muted">Browse Domains</a></li>
                    <li><a href="<?php echo route('blog'); ?>" class="text-decoration-none text-muted">Blog</a></li>
                    <li><a href="<?php echo route('contact'); ?>" class="text-decoration-none text-muted">Contact</a></li>
                </ul>
            </div>
            <div class="col-md-3 mb-4">
                <h5>Legal</h5>
                <ul class="list-unstyled">
                    <li><a href="#" class="text-decoration-none text-muted">Privacy Policy</a></li>
                    <li><a href="#" class="text-decoration-none text-muted">Terms of Service</a></li>
                </ul>
            </div>
            <div class="col-md-3 mb-4">
                <h5>Contact</h5>
                <p class="text-muted"><?php echo SITE_EMAIL; ?></p>
            </div>
        </div>
        <div class="border-top pt-4 text-center text-muted">
            <p>&copy; 2024 <?php echo SITE_NAME; ?>. All rights reserved.</p>
        </div>
    </div>
</footer>