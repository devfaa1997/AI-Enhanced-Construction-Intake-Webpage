<section class="intake-section" id="intake-form">
    <div class="container">
        <div class="intake-container">
            <div class="intake-card">
                <div class="intake-header">
                    <h2>Start Your Project</h2>
                    <p>Tell us about your vision and we'll bring it to life</p>
                </div>
                <div class="intake-progress">
                    <div class="progress-step active" data-step="1">
                        <span class="step-number">1</span>
                        <span class="step-label">Personal</span>
                    </div>
                    <div class="step-line"></div>
                    <div class="progress-step" data-step="2">
                        <span class="step-number">2</span>
                        <span class="step-label">Project</span>
                    </div>
                    <div class="step-line"></div>
                    <div class="progress-step" data-step="3">
                        <span class="step-number">3</span>
                        <span class="step-label">Specs</span>
                    </div>
                    <div class="step-line"></div>
                    <div class="progress-step" data-step="4">
                        <span class="step-number">4</span>
                        <span class="step-label">Photos</span>
                    </div>
                    <div class="step-line"></div>
                    <div class="progress-step" data-step="5">
                        <span class="step-number">5</span>
                        <span class="step-label">Review</span>
                    </div>
                </div>
                <div class="intake-body">
                    <form id="intake-form-data" method="POST" action="process.php">
                        <!-- Step 1: Personal Information -->
                        <div class="intake-step active" data-step="1">
                            <h3>Personal Information</h3>
                            <p style="margin-bottom: 1.5rem; color: var(--gray-500);">Let's start with your contact details</p>
                            <div class="form-grid">
                                <div class="form-group">
                                    <label>Full Name <span>*</span></label>
                                    <input type="text" name="full_name" id="full-name" placeholder="Please enter your name" required>
                                </div>
                                <div class="form-group">
                                    <label>Email Address <span>*</span></label>
                                    <input type="email" name="email" id="email" placeholder="Please enter a valid email" required>
                                </div>
                                <div class="form-group">
                                    <label>Phone Number <span>*</span></label>
                                    <input type="tel" name="phone" id="phone" placeholder="Please enter your phone number" required>
                                </div>
                                <div class="form-group">
                                    <label>Preferred Contact Method</label>
                                    <div class="radio-group" id="contact-method">
                                        <label class="radio-option">
                                            <input type="radio" name="contact_method" value="email">
                                            <i class="fas fa-envelope"></i> Email
                                        </label>
                                        <label class="radio-option">
                                            <input type="radio" name="contact_method" value="phone">
                                            <i class="fas fa-phone"></i> Phone
                                        </label>
                                        <label class="radio-option">
                                            <input type="radio" name="contact_method" value="both">
                                            <i class="fas fa-random"></i> Both
                                        </label>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Step 2: Project Details -->
                        <div class="intake-step" data-step="2">
                            <h3>Project Details</h3>
                            <p style="margin-bottom: 1.5rem; color: var(--gray-500);">Tell us about your construction project</p>
                            <div class="form-grid">
                                <div class="form-group">
                                    <label>Project Type <span>*</span></label>
                                    <select name="project_type" id="project-type" required>
                                        <option value="">Select project type</option>
                                        <option value="new-construction">New Construction</option>
                                        <option value="renovation">Renovation</option>
                                        <option value="home-addition">Home Addition</option>
                                        <option value="commercial">Commercial</option>
                                    </select>
                                </div>
                                <div class="form-group">
                                    <label>Estimated Timeline</label>
                                    <select name="timeline" id="timeline">
                                        <option value="">Select timeline</option>
                                        <option value="asap">ASAP</option>
                                        <option value="1-3-months">1-3 Months</option>
                                        <option value="3-6-months">3-6 Months</option>
                                        <option value="6-12-months">6-12 Months</option>
                                        <option value="flexible">Flexible</option>
                                    </select>
                                </div>
                                <div class="form-group full-width">
                                    <label>Property Address</label>
                                    <input type="text" name="property_address" id="property-address" placeholder="Enter the property address">
                                </div>
                                <div class="form-group full-width">
                                    <label>Budget Range</label>
                                    <select name="budget" id="budget">
                                        <option value="">Select budget range</option>
                                        <option value="100-250k">$100,000 - $250,000</option>
                                        <option value="250-500k">$250,000 - $500,000</option>
                                        <option value="500k-1m">$500,000 - $1,000,000</option>
                                        <option value="1m+">$1,000,000+</option>
                                        <option value="not-sure">Not Sure Yet</option>
                                    </select>
                                </div>
                            </div>
                        </div>

                        <!-- Step 3: Specifications -->
                        <div class="intake-step" data-step="3">
                            <h3>Specifications</h3>
                            <p style="margin-bottom: 1.5rem; color: var(--gray-500);">Help us understand your requirements</p>
                            <div class="form-grid">
                                <div class="form-group">
                                    <label>Square Footage</label>
                                    <input type="number" name="sqft" id="sqft" placeholder="e.g., 2500">
                                </div>
                                <div class="form-group">
                                    <label>Number of Bedrooms</label>
                                    <select name="bedrooms" id="bedrooms">
                                        <option value="">Select</option>
                                        <option value="1">1</option>
                                        <option value="2">2</option>
                                        <option value="3">3</option>
                                        <option value="4">4</option>
                                        <option value="5+">5+</option>
                                    </select>
                                </div>
                                <div class="form-group">
                                    <label>Number of Bathrooms</label>
                                    <select name="bathrooms" id="bathrooms">
                                        <option value="">Select</option>
                                        <option value="1">1</option>
                                        <option value="2">2</option>
                                        <option value="3">3</option>
                                        <option value="4">4</option>
                                        <option value="4+">4+</option>
                                    </select>
                                </div>
                                <div class="form-group full-width">
                                    <label>Style Preferences</label>
                                    <div class="checkbox-grid" id="style-preferences">
                                        <label class="checkbox-option">
                                            <input type="checkbox" name="style[]" value="modern"> Modern
                                        </label>
                                        <label class="checkbox-option">
                                            <input type="checkbox" name="style[]" value="traditional"> Traditional
                                        </label>
                                        <label class="checkbox-option">
                                            <input type="checkbox" name="style[]" value="contemporary"> Contemporary
                                        </label>
                                        <label class="checkbox-option">
                                            <input type="checkbox" name="style[]" value="minimalist"> Minimalist
                                        </label>
                                        <label class="checkbox-option">
                                            <input type="checkbox" name="style[]" value="mediterranean"> Mediterranean
                                        </label>
                                        <label class="checkbox-option">
                                            <input type="checkbox" name="style[]" value="rustic"> Rustic
                                        </label>
                                    </div>
                                </div>
                                <div class="form-group full-width">
                                    <label>Must-Have Features</label>
                                    <textarea name="features" id="features" placeholder="List any must-have features for your project..."></textarea>
                                </div>
                            </div>
                        </div>

                        <!-- Step 4: Photos -->
                        <div class="intake-step" data-step="4">
                            <h3>Site Photos</h3>
                            <p style="margin-bottom: 1.5rem; color: var(--gray-500);">Upload photos of your property site</p>
                            <div class="file-upload" id="file-upload">
                                <div class="file-upload-icon">
                                    <i class="fas fa-cloud-upload-alt"></i>
                                </div>
                                <p>Drag & drop photos here or browse</p>
                                <span>PNG, JPG up to 10MB each</span>
                                <input type="file" id="file-input" name="site_photos[]" multiple accept="image/*" style="display: none;">
                            </div>
                            <div id="uploaded-files" style="margin-top: 1rem;"></div>
                        </div>

                        <!-- Step 5: Review -->
                        <div class="intake-step" data-step="5">
                            <h3>Review & Submit</h3>
                            <p style="margin-bottom: 1.5rem; color: var(--gray-500);">Please review your information before submitting</p>
                            
                            <div class="review-section">
                                <div class="review-header">
                                    <h4>Personal Information</h4>
                                    <span class="review-edit" onclick="goToStep(1)">Edit</span>
                                </div>
                                <div class="review-item"><strong>Name:</strong> <span id="review-name">-</span></div>
                                <div class="review-item"><strong>Email:</strong> <span id="review-email">-</span></div>
                                <div class="review-item"><strong>Phone:</strong> <span id="review-phone">-</span></div>
                                <div class="review-item"><strong>Contact via:</strong> <span id="review-contact">-</span></div>
                            </div>

                            <div class="review-section">
                                <div class="review-header">
                                    <h4>Project Details</h4>
                                    <span class="review-edit" onclick="goToStep(2)">Edit</span>
                                </div>
                                <div class="review-item"><strong>Type:</strong> <span id="review-project-type">-</span></div>
                                <div class="review-item"><strong>Address:</strong> <span id="review-address">-</span></div>
                                <div class="review-item"><strong>Timeline:</strong> <span id="review-timeline">-</span></div>
                                <div class="review-item"><strong>Budget:</strong> <span id="review-budget">-</span></div>
                            </div>

                            <div class="review-section">
                                <div class="review-header">
                                    <h4>Specifications</h4>
                                    <span class="review-edit" onclick="goToStep(3)">Edit</span>
                                </div>
                                <div class="review-item"><strong>Size:</strong> <span id="review-sqft">-</span> sq ft</div>
                                <div class="review-item"><strong>Bedrooms:</strong> <span id="review-bedrooms">-</span></div>
                                <div class="review-item"><strong>Bathrooms:</strong> <span id="review-bathrooms">-</span></div>
                                <div class="review-item"><strong>Features:</strong> <span id="review-features">-</span></div>
                            </div>

                            <button type="submit" class="btn-submit">
                                <i class="fas fa-paper-plane"></i> Submit Project
                            </button>
                        </div>
                    </form>

                    <!-- Success Message -->
                    <div class="success-message" id="success-message">
                        <div class="success-icon">
                            <i class="fas fa-check"></i>
                        </div>
                        <h3>Project Submitted Successfully!</h3>
                        <p>Thank you for your submission. Our team will review your project details and get back to you within 24-48 hours.</p>
                        <button class="btn btn-primary" onclick="resetForm()">
                            <i class="fas fa-plus"></i> Start New Project
                        </button>
                    </div>

                    <div class="intake-nav" id="intake-nav">
                        <button class="btn-back" id="btn-back" onclick="prevStep()" style="display: none;">
                            <i class="fas fa-arrow-left"></i> Back
                        </button>
                        <button class="btn-next" id="btn-next" onclick="nextStep()">
                            Next <i class="fas fa-arrow-right"></i>
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<style>
.intake-section {
    padding: 8rem 0;
    background: var(--light);
}

.intake-container {
    max-width: 900px;
    margin: 0 auto;
}

.intake-card {
    background: white;
    border-radius: 24px;
    box-shadow: 0 20px 60px rgba(0, 0, 0, 0.08);
    overflow: hidden;
}

.intake-header {
    background: var(--gradient);
    padding: 3rem;
    text-align: center;
    color: white;
}

.intake-header h2 {
    font-size: 2rem;
    font-weight: 800;
    margin-bottom: 0.5rem;
}

.intake-header p {
    opacity: 0.9;
}

.intake-progress {
    display: flex;
    justify-content: center;
    gap: 0.5rem;
    padding: 2rem;
    background: var(--gray-100);
    flex-wrap: wrap;
}

.progress-step {
    display: flex;
    align-items: center;
    gap: 0.5rem;
}

.step-number {
    width: 32px;
    height: 32px;
    border-radius: 50%;
    background: var(--gray-300);
    color: white;
    display: flex;
    align-items: center;
    justify-content: center;
    font-weight: 600;
    font-size: 0.875rem;
    transition: all 0.3s;
}

.progress-step.active .step-number,
.progress-step.completed .step-number {
    background: var(--primary);
}

.progress-step.completed .step-number {
    background: var(--success);
}

.step-label {
    font-size: 0.875rem;
    color: var(--gray-500);
    font-weight: 500;
}

.progress-step.active .step-label,
.progress-step.completed .step-label {
    color: var(--secondary);
}

.step-line {
    width: 40px;
    height: 2px;
    background: var(--gray-300);
}

.intake-body {
    padding: 3rem;
}

.intake-step {
    display: none;
}

.intake-step.active {
    display: block;
    animation: fadeIn 0.4s ease;
}

.intake-step h3 {
    font-size: 1.5rem;
    font-weight: 700;
    color: var(--secondary);
    margin-bottom: 2rem;
}

.form-grid {
    display: grid;
    grid-template-columns: repeat(2, 1fr);
    gap: 1.5rem;
}

.form-group {
    display: flex;
    flex-direction: column;
    gap: 0.5rem;
}

.form-group.full-width {
    grid-column: 1 / -1;
}

.form-group label {
    font-weight: 600;
    color: var(--gray-700);
    font-size: 0.95rem;
}

.form-group label span {
    color: var(--danger);
}

.form-group input,
.form-group select,
.form-group textarea {
    padding: 1rem;
    border: 2px solid var(--gray-200);
    border-radius: 12px;
    font-size: 1rem;
    font-family: inherit;
    transition: all 0.3s;
}

.form-group input:focus,
.form-group select:focus,
.form-group textarea:focus {
    outline: none;
    border-color: var(--primary);
    box-shadow: 0 0 0 4px rgba(37, 99, 235, 0.1);
}

.form-group textarea {
    min-height: 120px;
    resize: vertical;
}

.radio-group {
    display: flex;
    gap: 1rem;
    flex-wrap: wrap;
}

.radio-option {
    display: flex;
    align-items: center;
    gap: 0.5rem;
    padding: 0.75rem 1.25rem;
    border: 2px solid var(--gray-200);
    border-radius: 10px;
    cursor: pointer;
    transition: all 0.3s;
}

.radio-option:hover {
    border-color: var(--primary);
}

.radio-option.selected {
    border-color: var(--primary);
    background: rgba(37, 99, 235, 0.05);
}

.radio-option input {
    display: none;
}

.checkbox-grid {
    display: grid;
    grid-template-columns: repeat(3, 1fr);
    gap: 0.75rem;
}

.checkbox-option {
    display: flex;
    align-items: center;
    gap: 0.5rem;
    padding: 0.75rem 1rem;
    border: 2px solid var(--gray-200);
    border-radius: 10px;
    cursor: pointer;
    transition: all 0.3s;
    font-size: 0.9rem;
}

.checkbox-option:hover {
    border-color: var(--primary);
}

.checkbox-option.selected {
    border-color: var(--primary);
    background: rgba(37, 99, 235, 0.05);
}

.checkbox-option input {
    display: none;
}

.file-upload {
    border: 2px dashed var(--gray-300);
    border-radius: 16px;
    padding: 3rem;
    text-align: center;
    cursor: pointer;
    transition: all 0.3s;
}

.file-upload:hover {
    border-color: var(--primary);
    background: rgba(37, 99, 235, 0.03);
}

.file-upload-icon {
    font-size: 3rem;
    color: var(--gray-400);
    margin-bottom: 1rem;
}

.file-upload p {
    color: var(--gray-500);
    margin-bottom: 0.5rem;
}

.file-upload span {
    color: var(--primary);
    font-weight: 600;
}

.review-section {
    background: var(--gray-100);
    border-radius: 16px;
    padding: 1.5rem;
    margin-bottom: 1.5rem;
}

.review-header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-bottom: 1rem;
}

.review-header h4 {
    color: var(--secondary);
    font-weight: 700;
}

.review-edit {
    color: var(--primary);
    font-weight: 600;
    cursor: pointer;
}

.review-item {
    display: flex;
    padding: 0.5rem 0;
    color: var(--gray-600);
}

.review-item strong {
    min-width: 150px;
    color: var(--gray-700);
}

.intake-nav {
    display: flex;
    justify-content: space-between;
    margin-top: 2rem;
    padding-top: 2rem;
    border-top: 1px solid var(--gray-200);
}

.btn-back {
    padding: 1rem 2rem;
    background: var(--gray-200);
    color: var(--gray-700);
    border: none;
    border-radius: 12px;
    font-weight: 600;
    cursor: pointer;
    transition: all 0.3s;
    display: flex;
    align-items: center;
    gap: 0.5rem;
    font-family: inherit;
}

.btn-back:hover {
    background: var(--gray-300);
}

.btn-next {
    padding: 1rem 2rem;
    background: var(--gradient);
    color: white;
    border: none;
    border-radius: 12px;
    font-weight: 600;
    cursor: pointer;
    transition: all 0.3s;
    display: flex;
    align-items: center;
    gap: 0.5rem;
    font-family: inherit;
}

.btn-next:hover {
    transform: translateY(-2px);
    box-shadow: 0 10px 30px rgba(37, 99, 235, 0.3);
}

.btn-submit {
    width: 100%;
    background: var(--gradient);
    color: white;
    padding: 1.25rem;
    border: none;
    border-radius: 12px;
    font-weight: 700;
    font-size: 1.1rem;
    cursor: pointer;
    transition: all 0.3s;
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 0.5rem;
    font-family: inherit;
}

.btn-submit:hover {
    transform: translateY(-3px);
    box-shadow: 0 15px 40px rgba(37, 99, 235, 0.3);
}

.success-message {
    display: none;
    text-align: center;
    padding: 3rem;
}

.success-message.show {
    display: block;
    animation: fadeIn 0.5s ease;
}

.success-icon {
    width: 100px;
    height: 100px;
    background: rgba(16, 185, 129, 0.1);
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    margin: 0 auto 2rem;
    font-size: 3rem;
    color: var(--success);
}

.success-message h3 {
    font-size: 2rem;
    color: var(--secondary);
    margin-bottom: 1rem;
}

.success-message p {
    color: var(--gray-500);
    margin-bottom: 2rem;
}

@media (max-width: 768px) {
    .form-grid,
    .checkbox-grid {
        grid-template-columns: 1fr;
    }
    
    .intake-body {
        padding: 1.5rem;
    }
    
    .step-line {
        display: none;
    }
}
</style>
