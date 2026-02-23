<section class="projects" id="projects">
    <div class="container">
        <div class="section-header">
            <span class="section-label">Our Projects</span>
            <h2 class="section-title">Explore Our Portfolio</h2>
            <p class="section-desc">Completed and ongoing construction projects</p>
        </div>
        <div class="projects-grid">
            <?php foreach($projects as $project): ?>
            <div class="project-card">
                <div class="project-image">
                    <img src="<?php echo $project['image']; ?>" alt="<?php echo $project['title']; ?>">
                    <span class="project-status <?php echo $project['status']; ?>">
                        <?php 
                        $status_labels = ['planning' => 'Planning', 'in-progress' => 'In Progress', 'completed' => 'Completed'];
                        echo $status_labels[$project['status']]; 
                        ?>
                    </span>
                </div>
                <div class="project-content">
                    <h3><?php echo $project['title']; ?></h3>
                    <p><?php echo $project['desc']; ?></p>
                    <div class="project-progress">
                        <div class="progress-bar">
                            <div class="progress-fill" style="width: <?php echo $project['progress']; ?>%;"></div>
                        </div>
                        <span class="progress-text"><?php echo $project['progress']; ?>%</span>
                    </div>
                    <div class="project-chat-btn">
                        <i class="fas fa-comments"></i> View Chat
                    </div>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<style>
.projects {
    padding: 8rem 0;
    background: white;
}

.projects-grid {
    display: grid;
    grid-template-columns: repeat(3, 1fr);
    gap: 2rem;
}

.project-card {
    border-radius: 20px;
    overflow: hidden;
    background: var(--light);
    transition: all 0.3s ease;
}

.project-card:hover {
    transform: translateY(-10px);
    box-shadow: 0 25px 50px rgba(0, 0, 0, 0.1);
}

.project-image {
    height: 220px;
    position: relative;
    overflow: hidden;
}

.project-image img {
    width: 100%;
    height: 100%;
    object-fit: cover;
    transition: transform 0.5s ease;
}

.project-card:hover .project-image img {
    transform: scale(1.1);
}

.project-status {
    position: absolute;
    top: 1rem;
    left: 1rem;
    padding: 0.5rem 1rem;
    border-radius: 8px;
    font-size: 0.75rem;
    font-weight: 700;
    text-transform: uppercase;
    letter-spacing: 0.5px;
}

.project-status.planning {
    background: var(--warning);
    color: white;
}

.project-status.in-progress {
    background: var(--primary);
    color: white;
}

.project-status.completed {
    background: var(--success);
    color: white;
}

.project-content {
    padding: 1.5rem;
}

.project-content h3 {
    font-size: 1.25rem;
    font-weight: 700;
    color: var(--secondary);
    margin-bottom: 0.5rem;
}

.project-content p {
    color: var(--gray-500);
    font-size: 0.9rem;
    margin-bottom: 1rem;
}

.project-progress {
    display: flex;
    align-items: center;
    gap: 1rem;
}

.progress-bar {
    flex: 1;
    height: 8px;
    background: var(--gray-200);
    border-radius: 4px;
    overflow: hidden;
}

.progress-fill {
    height: 100%;
    background: var(--gradient);
    border-radius: 4px;
    transition: width 0.5s ease;
}

.progress-text {
    font-size: 0.875rem;
    font-weight: 600;
    color: var(--gray-600);
}

.project-chat-btn {
    display: inline-flex;
    align-items: center;
    gap: 0.5rem;
    margin-top: 1rem;
    padding: 0.75rem 1.25rem;
    background: var(--gray-100);
    border-radius: 8px;
    color: var(--gray-600);
    font-weight: 600;
    font-size: 0.875rem;
    cursor: pointer;
    transition: all 0.3s;
}

.project-chat-btn:hover {
    background: var(--primary);
    color: white;
}

@media (max-width: 992px) {
    .projects-grid {
        grid-template-columns: repeat(2, 1fr);
    }
}

@media (max-width: 576px) {
    .projects-grid {
        grid-template-columns: 1fr;
    }
    
    .projects {
        padding: 4rem 0;
    }
}
</style>
