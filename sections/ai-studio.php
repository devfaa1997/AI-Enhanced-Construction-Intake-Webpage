<section class="ai-studio" id="ai-studio">
    <div class="container">
        <div class="section-header">
            <span class="section-label">AI Studio</span>
            <h2 class="section-title">Powerful AI Tools</h2>
            <p class="section-desc">Visualize, estimate, and plan your construction project</p>
        </div>
        
        <div class="ai-tabs">
            <button class="ai-tab active" data-tab="rendering">
                <i class="fas fa-cube"></i> Building Renderer
            </button>
            <button class="ai-tab" data-tab="estimator">
                <i class="fas fa-calculator"></i> Cost Estimator
            </button>
            <button class="ai-tab" data-tab="chat">
                <i class="fas fa-comments"></i> AI Chat
            </button>
        </div>

        <!-- Rendering Panel -->
        <div class="ai-panel active" id="rendering-panel">
            <div class="rendering-input">
                <input type="text" id="building-desc" placeholder="Describe your dream building...">
                <select id="render-style">
                    <option value="">Select Style</option>
                    <option value="modern">Modern</option>
                    <option value="traditional">Traditional</option>
                    <option value="contemporary">Contemporary</option>
                    <option value="minimalist">Minimalist</option>
                    <option value="luxury">Luxury</option>
                </select>
                <button class="btn-generate" onclick="generateRendering()">
                    <i class="fas fa-magic"></i> Generate Rendering
                </button>
            </div>
            <div class="rendering-result" id="rendering-result">
                <div class="rendering-image">
                    <div class="rendering-badge">
                        <i class="fas fa-check-circle"></i> AI Generated
                    </div>
                </div>
            </div>
        </div>

        <!-- Estimator Panel -->
        <div class="ai-panel" id="estimator-panel">
            <div class="estimator-form">
                <div class="form-group">
                    <label>Project Type</label>
                    <select id="est-project-type">
                        <option value="">Select project type</option>
                        <option value="new">New Construction</option>
                        <option value="renovation">Renovation</option>
                        <option value="addition">Home Addition</option>
                        <option value="commercial">Commercial</option>
                    </select>
                </div>
                <div class="form-group">
                    <label>Square Footage</label>
                    <input type="number" id="est-sqft" placeholder="e.g., 2500">
                </div>
                <div class="form-group">
                    <label>Number of Bedrooms</label>
                    <select id="est-bedrooms">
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
                    <select id="est-bathrooms">
                        <option value="">Select</option>
                        <option value="1">1</option>
                        <option value="2">2</option>
                        <option value="3">3</option>
                        <option value="4">4</option>
                        <option value="4+">4+</option>
                    </select>
                </div>
            </div>
            <button class="btn-generate" style="margin-top: 1.5rem; width: 100%;" onclick="calculateEstimate()">
                <i class="fas fa-calculator"></i> Calculate Estimate
            </button>
            <div class="estimator-result" id="estimator-result">
                <div class="cost-breakdown">
                    <div class="cost-item">
                        <span>Foundation & Framing</span>
                        <span id="cost-foundation">$0</span>
                    </div>
                    <div class="cost-item">
                        <span>Exterior & Roofing</span>
                        <span id="cost-exterior">$0</span>
                    </div>
                    <div class="cost-item">
                        <span>Interior Finishes</span>
                        <span id="cost-interior">$0</span>
                    </div>
                    <div class="cost-item">
                        <span>Plumbing & Electrical</span>
                        <span id="cost-plumbing">$0</span>
                    </div>
                    <div class="cost-item">
                        <span>Permits & Contingency (10%)</span>
                        <span id="cost-permits">$0</span>
                    </div>
                    <div class="cost-item">
                        <span>Estimated Total</span>
                        <span id="cost-total">$0</span>
                    </div>
                </div>
            </div>
        </div>

        <!-- Chat Panel -->
        <div class="ai-panel" id="chat-panel">
            <div class="chat-container">
                <div class="chat-messages" id="chat-messages">
                    <div class="chat-message bot">
                        <div class="chat-avatar"><i class="fas fa-robot"></i></div>
                        <div class="chat-bubble">Hello! I'm your AI construction assistant. I can help you with project planning, cost estimates, design questions, and more. How can I assist you today?</div>
                    </div>
                </div>
                <div class="chat-input-container">
                    <input type="text" class="chat-input" id="chat-input" placeholder="Ask about timeline, rendering, cost estimate, financing...">
                    <button class="chat-send" onclick="sendMessage()">
                        <i class="fas fa-paper-plane"></i>
                    </button>
                </div>
            </div>
        </div>
    </div>
</section>

<style>
.ai-studio {
    padding: 8rem 0;
    background: var(--secondary);
    position: relative;
    overflow: hidden;
}

.ai-studio::before {
    content: '';
    position: absolute;
    top: -50%;
    left: -20%;
    width: 60%;
    height: 200%;
    background: radial-gradient(ellipse, rgba(37, 99, 235, 0.15) 0%, transparent 70%);
    pointer-events: none;
}

.ai-studio .section-header {
    position: relative;
    z-index: 2;
}

.ai-studio .section-label {
    background: rgba(245, 158, 11, 0.2);
    color: var(--accent-light);
}

.ai-studio .section-title {
    color: white;
}

.ai-studio .section-desc {
    color: var(--gray-400);
}

.ai-tabs {
    display: flex;
    justify-content: center;
    gap: 1rem;
    margin-bottom: 3rem;
    position: relative;
    z-index: 2;
    flex-wrap: wrap;
}

.ai-tab {
    padding: 1rem 2rem;
    background: rgba(255, 255, 255, 0.05);
    border: 1px solid rgba(255, 255, 255, 0.1);
    border-radius: 12px;
    color: var(--gray-300);
    font-weight: 600;
    cursor: pointer;
    transition: all 0.3s;
    display: flex;
    align-items: center;
    gap: 0.5rem;
}

.ai-tab.active {
    background: var(--gradient);
    color: white;
    border-color: transparent;
}

.ai-tab:hover:not(.active) {
    background: rgba(255, 255, 255, 0.1);
    color: white;
}

.ai-panel {
    display: none;
    background: rgba(255, 255, 255, 0.03);
    border: 1px solid rgba(255, 255, 255, 0.1);
    border-radius: 24px;
    padding: 3rem;
    max-width: 900px;
    margin: 0 auto;
    position: relative;
    z-index: 2;
}

.ai-panel.active {
    display: block;
    animation: fadeIn 0.5s ease;
}

/* Rendering Panel */
.rendering-input {
    display: flex;
    flex-direction: column;
    gap: 1.5rem;
}

.rendering-input input,
.rendering-input select {
    width: 100%;
    padding: 1rem 1.25rem;
    background: rgba(255, 255, 255, 0.05);
    border: 1px solid rgba(255, 255, 255, 0.15);
    border-radius: 12px;
    color: white;
    font-size: 1rem;
    font-family: inherit;
}

.rendering-input input::placeholder {
    color: var(--gray-400);
}

.rendering-input select {
    color: var(--gray-300);
    cursor: pointer;
}

.rendering-input select option {
    background: var(--gray-800);
}

.btn-generate {
    background: var(--gradient-warm);
    color: white;
    padding: 1rem 2rem;
    border-radius: 12px;
    font-weight: 600;
    border: none;
    cursor: pointer;
    transition: all 0.3s;
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 0.5rem;
    font-size: 1rem;
}

.btn-generate:hover {
    transform: translateY(-2px);
    box-shadow: 0 15px 40px rgba(245, 158, 11, 0.3);
}

.rendering-result {
    margin-top: 2rem;
    display: none;
}

.rendering-result.show {
    display: block;
    animation: fadeIn 0.5s ease;
}

.rendering-image {
    width: 100%;
    height: 350px;
    background: url('https://images.unsplash.com/photo-1600585154340-be6161a56a0c?w=1200&q=80') center/cover;
    border-radius: 16px;
    position: relative;
    overflow: hidden;
}

.rendering-image::after {
    content: '';
    position: absolute;
    inset: 0;
    background: linear-gradient(135deg, rgba(37, 99, 235, 0.3) 0%, rgba(124, 58, 237, 0.3) 100%);
}

.rendering-badge {
    position: absolute;
    top: 1rem;
    right: 1rem;
    background: rgba(0, 0, 0, 0.6);
    backdrop-filter: blur(10px);
    color: white;
    padding: 0.5rem 1rem;
    border-radius: 8px;
    font-size: 0.875rem;
    display: flex;
    align-items: center;
    gap: 0.5rem;
    z-index: 2;
}

/* Estimator Panel */
.estimator-form {
    display: grid;
    grid-template-columns: repeat(2, 1fr);
    gap: 1.5rem;
}

.estimator-form .form-group {
    display: flex;
    flex-direction: column;
    gap: 0.5rem;
}

.estimator-form label {
    color: var(--gray-300);
    font-size: 0.875rem;
    font-weight: 500;
}

.estimator-form input,
.estimator-form select {
    padding: 1rem;
    background: rgba(255, 255, 255, 0.05);
    border: 1px solid rgba(255, 255, 255, 0.15);
    border-radius: 12px;
    color: white;
    font-size: 1rem;
    font-family: inherit;
}

.estimator-form select {
    color: var(--gray-300);
    cursor: pointer;
}

.estimator-form select option {
    background: var(--gray-800);
}

.estimator-result {
    margin-top: 2rem;
    display: none;
}

.estimator-result.show {
    display: block;
    animation: fadeIn 0.5s ease;
}

.cost-breakdown {
    background: rgba(255, 255, 255, 0.03);
    border: 1px solid rgba(255, 255, 255, 0.1);
    border-radius: 16px;
    padding: 1.5rem;
}

.cost-item {
    display: flex;
    justify-content: space-between;
    padding: 1rem 0;
    border-bottom: 1px solid rgba(255, 255, 255, 0.1);
    color: var(--gray-300);
}

.cost-item:last-child {
    border-bottom: none;
    color: white;
    font-weight: 700;
    font-size: 1.25rem;
    padding-top: 1.5rem;
}

.cost-item span:last-child {
    font-weight: 600;
}

/* Chat Panel */
.chat-container {
    display: flex;
    flex-direction: column;
    height: 400px;
}

.chat-messages {
    flex: 1;
    overflow-y: auto;
    padding: 1rem;
    display: flex;
    flex-direction: column;
    gap: 1rem;
}

.chat-message {
    display: flex;
    gap: 1rem;
    animation: fadeIn 0.3s ease;
}

.chat-message.user {
    flex-direction: row-reverse;
}

.chat-avatar {
    width: 40px;
    height: 40px;
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    flex-shrink: 0;
}

.chat-message.bot .chat-avatar {
    background: var(--gradient);
    color: white;
}

.chat-message.user .chat-avatar {
    background: var(--gray-600);
    color: white;
}

.chat-bubble {
    background: rgba(255, 255, 255, 0.05);
    border: 1px solid rgba(255, 255, 255, 0.1);
    padding: 1rem;
    border-radius: 16px;
    max-width: 70%;
    color: var(--gray-200);
    font-size: 0.95rem;
}

.chat-message.user .chat-bubble {
    background: var(--primary);
    border-color: var(--primary);
    color: white;
}

.chat-input-container {
    display: flex;
    gap: 1rem;
    padding: 1rem;
    border-top: 1px solid rgba(255, 255, 255, 0.1);
}

.chat-input {
    flex: 1;
    padding: 1rem;
    background: rgba(255, 255, 255, 0.05);
    border: 1px solid rgba(255, 255, 255, 0.15);
    border-radius: 12px;
    color: white;
    font-size: 1rem;
    font-family: inherit;
}

.chat-input::placeholder {
    color: var(--gray-400);
}

.chat-send {
    padding: 1rem 1.5rem;
    background: var(--gradient);
    border: none;
    border-radius: 12px;
    color: white;
    cursor: pointer;
    transition: all 0.3s;
}

.chat-send:hover {
    transform: translateY(-2px);
}

@media (max-width: 768px) {
    .ai-panel {
        padding: 1.5rem;
    }
    
    .estimator-form {
        grid-template-columns: 1fr;
    }
    
    .chat-bubble {
        max-width: 85%;
    }
}
</style>
