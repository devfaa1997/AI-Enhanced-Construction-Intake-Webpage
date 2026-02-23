<section class="testimonials" id="testimonials">
    <div class="container">
        <div class="section-header">
            <span class="section-label">Testimonials</span>
            <h2 class="section-title">What Our Clients Say</h2>
            <p class="section-desc">Hear from our clients about their experience</p>
        </div>
        <div class="testimonials-grid">
            <?php foreach($testimonials as $testimonial): ?>
            <div class="testimonial-card">
                <div class="testimonial-stars">
                    <i class="fas fa-star"></i>
                    <i class="fas fa-star"></i>
                    <i class="fas fa-star"></i>
                    <i class="fas fa-star"></i>
                    <i class="fas fa-star"></i>
                </div>
                <p class="testimonial-text">"<?php echo $testimonial['text']; ?>"</p>
                <div class="testimonial-author">
                    <div class="author-avatar"><?php echo $testimonial['initials']; ?></div>
                    <div class="author-info">
                        <h4><?php echo $testimonial['name']; ?></h4>
                        <span><?php echo $testimonial['project']; ?></span>
                    </div>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<style>
.testimonials {
    padding: 8rem 0;
    background: var(--secondary);
}

.testimonials .section-title {
    color: white;
}

.testimonials .section-desc {
    color: var(--gray-400);
}

.testimonials-grid {
    display: grid;
    grid-template-columns: repeat(3, 1fr);
    gap: 2rem;
}

.testimonial-card {
    background: rgba(255, 255, 255, 0.03);
    border: 1px solid rgba(255, 255, 255, 0.1);
    border-radius: 20px;
    padding: 2rem;
    transition: all 0.3s;
}

.testimonial-card:hover {
    background: rgba(255, 255, 255, 0.05);
    transform: translateY(-5px);
}

.testimonial-stars {
    color: var(--accent);
    margin-bottom: 1rem;
    font-size: 1.25rem;
}

.testimonial-text {
    color: var(--gray-300);
    font-size: 1rem;
    line-height: 1.7;
    margin-bottom: 1.5rem;
}

.testimonial-author {
    display: flex;
    align-items: center;
    gap: 1rem;
}

.author-avatar {
    width: 50px;
    height: 50px;
    border-radius: 50%;
    background: var(--gradient);
    display: flex;
    align-items: center;
    justify-content: center;
    color: white;
    font-weight: 700;
    font-size: 1.25rem;
}

.author-info h4 {
    color: white;
    font-weight: 600;
}

.author-info span {
    color: var(--gray-400);
    font-size: 0.875rem;
}

@media (max-width: 992px) {
    .testimonials-grid {
        grid-template-columns: repeat(2, 1fr);
    }
}

@media (max-width: 576px) {
    .testimonials-grid {
        grid-template-columns: 1fr;
    }
    
    .testimonials {
        padding: 4rem 0;
    }
}
</style>
