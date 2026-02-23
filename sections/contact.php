<section class="contact" id="contact">
    <div class="container">
        <div class="section-header">
            <span class="section-label">Contact Us</span>
            <h2 class="section-title">Get In Touch</h2>
            <p class="section-desc">Ready to start your project? Contact us today</p>
        </div>
        <div class="contact-grid">
            <div class="contact-card">
                <div class="contact-icon">
                    <i class="fas fa-map-marker-alt"></i>
                </div>
                <h4>Address</h4>
                <p><?php echo COMPANY_ADDRESS; ?></p>
            </div>
            <div class="contact-card">
                <div class="contact-icon">
                    <i class="fas fa-phone"></i>
                </div>
                <h4>Phone</h4>
                <p><?php echo COMPANY_PHONE; ?></p>
            </div>
            <div class="contact-card">
                <div class="contact-icon">
                    <i class="fas fa-envelope"></i>
                </div>
                <h4>Email</h4>
                <p><?php echo COMPANY_EMAIL; ?></p>
            </div>
            <div class="contact-card">
                <div class="contact-icon">
                    <i class="fas fa-clock"></i>
                </div>
                <h4>Hours</h4>
                <p><?php echo COMPANY_HOURS; ?></p>
            </div>
        </div>
        <div class="contact-form-container">
            <h3>Send Us a Message</h3>
            <form class="contact-form" method="POST" action="process.php?action=contact">
                <div class="form-group">
                    <input type="text" name="contact_name" placeholder="Your Name" required>
                </div>
                <div class="form-group">
                    <input type="email" name="contact_email" placeholder="Email Address" required>
                </div>
                <div class="form-group full-width">
                    <textarea name="contact_message" placeholder="Message" required></textarea>
                </div>
                <button type="submit" class="btn-submit">
                    <i class="fas fa-paper-plane"></i> Send Message
                </button>
            </form>
        </div>
    </div>
</section>

<style>
.contact {
    padding: 8rem 0;
    background: var(--light);
}

.contact-grid {
    display: grid;
    grid-template-columns: repeat(4, 1fr);
    gap: 2rem;
    margin-bottom: 4rem;
}

.contact-card {
    background: white;
    border-radius: 16px;
    padding: 2rem;
    text-align: center;
    transition: all 0.3s;
    box-shadow: 0 4px 20px rgba(0, 0, 0, 0.05);
}

.contact-card:hover {
    transform: translateY(-5px);
    box-shadow: 0 10px 40px rgba(0, 0, 0, 0.1);
}

.contact-icon {
    width: 60px;
    height: 60px;
    background: var(--gradient);
    border-radius: 16px;
    display: flex;
    align-items: center;
    justify-content: center;
    color: white;
    font-size: 1.5rem;
    margin: 0 auto 1rem;
}

.contact-card h4 {
    font-weight: 700;
    color: var(--secondary);
    margin-bottom: 0.5rem;
}

.contact-card p {
    color: var(--gray-500);
    font-size: 0.9rem;
    line-height: 1.6;
}

.contact-form-container {
    max-width: 700px;
    margin: 0 auto;
    background: white;
    border-radius: 24px;
    padding: 3rem;
    box-shadow: 0 10px 50px rgba(0, 0, 0, 0.08);
}

.contact-form-container h3 {
    font-size: 1.75rem;
    font-weight: 700;
    color: var(--secondary);
    text-align: center;
    margin-bottom: 2rem;
}

.contact-form {
    display: grid;
    grid-template-columns: repeat(2, 1fr);
    gap: 1.5rem;
}

.contact-form .form-group.full-width {
    grid-column: 1 / -1;
}

.contact-form input,
.contact-form textarea {
    width: 100%;
    padding: 1rem;
    border: 2px solid var(--gray-200);
    border-radius: 12px;
    font-size: 1rem;
    font-family: inherit;
    transition: all 0.3s;
}

.contact-form input:focus,
.contact-form textarea:focus {
    outline: none;
    border-color: var(--primary);
}

.contact-form textarea {
    min-height: 150px;
    resize: vertical;
}

@media (max-width: 992px) {
    .contact-grid {
        grid-template-columns: repeat(2, 1fr);
    }
}

@media (max-width: 576px) {
    .contact-grid {
        grid-template-columns: 1fr;
    }
    
    .contact-form {
        grid-template-columns: 1fr;
    }
    
    .contact {
        padding: 4rem 0;
    }
    
    .contact-form-container {
        padding: 1.5rem;
    }
}
</style>
