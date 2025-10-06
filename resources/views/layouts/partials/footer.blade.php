<footer class="footer mt-5">
    <div class="container">
        <div class="row">
            <div class="col-md-4">
                <h5>MyApp</h5>
                <p class="text-muted">A simple and powerful application built with Laravel.</p>
            </div>
            <div class="col-md-4">
                <h5>Quick Links</h5>
                <ul class="list-unstyled">
                    <li><a href="{{ url('/') }}" class="text-muted">Home</a></li>
                    <li><a href="#" class="text-muted">About</a></li>
                    <li><a href="#" class="text-muted">Services</a></li>
                    <li><a href="#" class="text-muted">Contact</a></li>
                </ul>
            </div>
            <div class="col-md-4">
                <h5>Connect With Us</h5>
                <div class="social-links">
                    <a href="#" class="text-muted me-2"><i class="fab fa-facebook"></i></a>
                    <a href="#" class="text-muted me-2"><i class="fab fa-twitter"></i></a>
                    <a href="#" class="text-muted me-2"><i class="fab fa-linkedin"></i></a>
                    <a href="#" class="text-muted"><i class="fab fa-github"></i></a>
                </div>
            </div>
        </div>
        <hr>
        <div class="row">
            <div class="col-md-12 text-center">
                <p class="text-muted">&copy; {{ date('Y') }} MyApp. All rights reserved.</p>
            </div>
        </div>
    </div>
</footer>