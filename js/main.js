document.addEventListener('DOMContentLoaded', function() {
    initNavbar();
    initAITabs();
    initChat();
    initIntakeForm();
    initContactForm();
    initSmoothScroll();
});

function initNavbar() {
    const navbar = document.getElementById('navbar');
    if (!navbar) return;

    window.addEventListener('scroll', () => {
        if (window.scrollY > 50) {
            navbar.classList.add('scrolled');
        } else {
            navbar.classList.remove('scrolled');
        }
    });
}

function initAITabs() {
    const aiTabs = document.querySelectorAll('.ai-tab');
    const aiPanels = document.querySelectorAll('.ai-panel');

    aiTabs.forEach(tab => {
        tab.addEventListener('click', () => {
            aiTabs.forEach(t => t.classList.remove('active'));
            aiPanels.forEach(p => p.classList.remove('active'));
            tab.classList.add('active');
            const panel = document.getElementById(`${tab.dataset.tab}-panel`);
            if (panel) {
                panel.classList.add('active');
            }
        });
    });
}

function generateRendering() {
    const desc = document.getElementById('building-desc');
    const style = document.getElementById('render-style');
    
    if (!desc || !style) return;
    
    if (!desc.value || !style.value) {
        alert('Please fill in all fields');
        return;
    }

    const result = document.getElementById('rendering-result');
    if (result) {
        result.classList.add('show');
    }
}

function calculateEstimate() {
    const type = document.getElementById('est-project-type');
    const sqft = document.getElementById('est-sqft');
    
    if (!type || !sqft) return;
    
    if (!type.value || !sqft.value) {
        alert('Please fill in all required fields');
        return;
    }

    const sqftValue = parseInt(sqft.value) || 0;
    const baseRate = type.value === 'commercial' ? 200 : 150;
    const total = sqftValue * baseRate;
    
    const foundation = total * 0.20;
    const exterior = total * 0.18;
    const interior = total * 0.35;
    const plumbing = total * 0.17;
    const permits = total * 0.10;

    const costFoundation = document.getElementById('cost-foundation');
    const costExterior = document.getElementById('cost-exterior');
    const costInterior = document.getElementById('cost-interior');
    const costPlumbing = document.getElementById('cost-plumbing');
    const costPermits = document.getElementById('cost-permits');
    const costTotal = document.getElementById('cost-total');

    if (costFoundation) costFoundation.textContent = '$' + foundation.toLocaleString();
    if (costExterior) costExterior.textContent = '$' + exterior.toLocaleString();
    if (costInterior) costInterior.textContent = '$' + interior.toLocaleString();
    if (costPlumbing) costPlumbing.textContent = '$' + plumbing.toLocaleString();
    if (costPermits) costPermits.textContent = '$' + permits.toLocaleString();
    if (costTotal) costTotal.textContent = '$' + (foundation + exterior + interior + plumbing + permits).toLocaleString();

    const result = document.getElementById('estimator-result');
    if (result) {
        result.classList.add('show');
    }
}

function initChat() {
    const chatInput = document.getElementById('chat-input');
    if (!chatInput) return;

    chatInput.addEventListener('keypress', (e) => {
        if (e.key === 'Enter') sendMessage();
    });
}

function sendMessage() {
    const input = document.getElementById('chat-input');
    const messagesContainer = document.getElementById('chat-messages');
    
    if (!input || !messagesContainer) return;
    
    const message = input.value.trim();
    if (!message) return;

    const userMsg = document.createElement('div');
    userMsg.className = 'chat-message user';
    userMsg.innerHTML = `
        <div class="chat-avatar"><i class="fas fa-user"></i></div>
        <div class="chat-bubble">${escapeHtml(message)}</div>
    `;
    messagesContainer.appendChild(userMsg);

    setTimeout(() => {
        const botMsg = document.createElement('div');
        botMsg.className = 'chat-message bot';
        
        const responses = {
            'timeline': 'For a typical custom home project, the timeline ranges from 6-12 months depending on size and complexity. We provide detailed project schedules with milestones.',
            'rendering': 'Our AI rendering service can create photorealistic visualizations within 24-48 hours. You can describe your dream space and our AI will generate multiple design options.',
            'cost': 'Our AI cost estimator provides accurate projections based on current material costs, labor rates, and your specific project requirements. Most projects range from $200-400 per sq ft.',
            'financing': 'We work with several lending partners who offer construction loans and mortgages tailored to custom building projects. Would you like us to connect you with a financing advisor?'
        };
        
        let response = "Thank you for your question! Our team will provide a detailed response shortly. In the meantime, feel free to explore our AI tools for instant answers.";
        const lowerMsg = message.toLowerCase();
        
        for (const [key, value] of Object.entries(responses)) {
            if (lowerMsg.includes(key)) {
                response = value;
                break;
            }
        }
        
        botMsg.innerHTML = `
            <div class="chat-avatar"><i class="fas fa-robot"></i></div>
            <div class="chat-bubble">${response}</div>
        `;
        messagesContainer.appendChild(botMsg);
        messagesContainer.scrollTop = messagesContainer.scrollHeight;
    }, 500);

    input.value = '';
    messagesContainer.scrollTop = messagesContainer.scrollHeight;
}

let currentStep = 1;
const totalSteps = 5;

function updateProgress() {
    document.querySelectorAll('.progress-step').forEach(step => {
        const stepNum = parseInt(step.dataset.step);
        step.classList.remove('active', 'completed');
        if (stepNum < currentStep) {
            step.classList.add('completed');
        } else if (stepNum === currentStep) {
            step.classList.add('active');
        }
    });

    document.querySelectorAll('.intake-step').forEach(step => {
        step.classList.remove('active');
        if (parseInt(step.dataset.step) === currentStep) {
            step.classList.add('active');
        }
    });

    const btnBack = document.getElementById('btn-back');
    const btnNext = document.getElementById('btn-next');
    
    if (btnBack) btnBack.style.display = currentStep > 1 ? 'flex' : 'none';
    if (btnNext) {
        btnNext.innerHTML = currentStep === totalSteps 
            ? 'Submit <i class="fas fa-paper-plane"></i>' 
            : 'Next <i class="fas fa-arrow-right"></i>';
    }
}

function nextStep() {
    if (currentStep < totalSteps) {
        if (currentStep === totalSteps - 1) {
            updateReview();
        }
        currentStep++;
        updateProgress();
    }
}

function prevStep() {
    if (currentStep > 1) {
        currentStep--;
        updateProgress();
    }
}

function goToStep(step) {
    currentStep = step;
    updateProgress();
}

function initIntakeForm() {
    const radioOptions = document.querySelectorAll('.radio-option');
    radioOptions.forEach(option => {
        option.addEventListener('click', () => {
            const input = option.querySelector('input');
            if (input) {
                radioOptions.forEach(o => o.classList.remove('selected'));
                option.classList.add('selected');
            }
        });
    });

    const checkboxOptions = document.querySelectorAll('.checkbox-option');
    checkboxOptions.forEach(option => {
        option.addEventListener('click', () => {
            const input = option.querySelector('input');
            if (input) {
                option.classList.toggle('selected');
                input.checked = !input.checked;
            }
        });
    });

    const fileUpload = document.getElementById('file-upload');
    const fileInput = document.getElementById('file-input');

    if (fileUpload && fileInput) {
        fileUpload.addEventListener('click', () => fileInput.click());

        fileInput.addEventListener('change', handleFiles);
    }

    const intakeForm = document.getElementById('intake-form-data');
    if (intakeForm) {
        intakeForm.addEventListener('submit', handleFormSubmit);
    }
}

function handleFiles() {
    const fileInput = document.getElementById('file-input');
    const container = document.getElementById('uploaded-files');
    
    if (!fileInput || !container) return;
    
    const files = fileInput.files;
    container.innerHTML = '';
    
    Array.from(files).forEach(file => {
        const div = document.createElement('div');
        div.style.cssText = 'display: inline-flex; align-items: center; gap: 0.5rem; background: #f1f5f9; padding: 0.5rem 1rem; border-radius: 8px; margin: 0.5rem 0.5rem 0 0;';
        div.innerHTML = `<i class="fas fa-image" style="color: var(--primary);"></i> ${file.name}`;
        container.appendChild(div);
    });
}

function updateReview() {
    const setText = (id, value) => {
        const el = document.getElementById(id);
        if (el) el.textContent = value || '-';
    };

    setText('review-name', document.getElementById('full-name')?.value);
    setText('review-email', document.getElementById('email')?.value);
    setText('review-phone', document.getElementById('phone')?.value);
    
    const contactMethod = document.querySelector('input[name="contact_method"]:checked');
    setText('review-contact', contactMethod ? contactMethod.value : '-');

    const projectType = document.getElementById('project-type');
    if (projectType) {
        setText('review-project-type', projectType.options[projectType.selectedIndex]?.text);
    }
    
    setText('review-address', document.getElementById('property-address')?.value);
    
    const timeline = document.getElementById('timeline');
    if (timeline) {
        setText('review-timeline', timeline.options[timeline.selectedIndex]?.text);
    }
    
    const budget = document.getElementById('budget');
    if (budget) {
        setText('review-budget', budget.options[budget.selectedIndex]?.text);
    }

    setText('review-sqft', document.getElementById('sqft')?.value);
    setText('review-bedrooms', document.getElementById('bedrooms')?.value);
    setText('review-bathrooms', document.getElementById('bathrooms')?.value);
    
    const features = document.getElementById('features');
    setText('review-features', features?.value || 'None specified');
}

function handleFormSubmit(e) {
    e.preventDefault();
    
    const formData = new FormData(e.target);
    
    fetch('process.php', {
        method: 'POST',
        body: formData
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            document.querySelectorAll('.intake-step').forEach(step => step.style.display = 'none');
            document.querySelector('.intake-progress').style.display = 'none';
            document.getElementById('intake-nav').style.display = 'none';
            document.getElementById('success-message').classList.add('show');
        } else {
            alert(data.message || 'Something went wrong. Please try again.');
        }
    })
    .catch(error => {
        console.error('Error:', error);
        alert('An error occurred. Please try again.');
    });
}

function resetForm() {
    document.getElementById('success-message').classList.remove('show');
    document.querySelectorAll('.intake-step').forEach(step => step.style.display = '');
    document.querySelector('.intake-progress').style.display = 'flex';
    document.getElementById('intake-nav').style.display = 'flex';
    
    currentStep = 1;
    updateProgress();
    
    document.getElementById('intake-form-data').reset();
    
    document.querySelectorAll('.radio-option, .checkbox-option').forEach(el => {
        el.classList.remove('selected');
    });
}

function initContactForm() {
    const contactForm = document.querySelector('.contact-form');
    if (!contactForm) return;

    contactForm.addEventListener('submit', function(e) {
        e.preventDefault();
        
        const formData = new FormData(contactForm);
        formData.append('action', 'contact');
        
        fetch('process.php', {
            method: 'POST',
            body: formData
        })
        .then(response => response.json())
        .then(data => {
            alert(data.message);
            if (data.success) {
                contactForm.reset();
            }
        })
        .catch(error => {
            console.error('Error:', error);
            alert('An error occurred. Please try again.');
        });
    });
}

function initSmoothScroll() {
    document.querySelectorAll('a[href^="#"]').forEach(anchor => {
        anchor.addEventListener('click', function(e) {
            e.preventDefault();
            const target = document.querySelector(this.getAttribute('href'));
            if (target) {
                target.scrollIntoView({ behavior: 'smooth', block: 'start' });
            }
        });
    });
}

function escapeHtml(text) {
    const div = document.createElement('div');
    div.textContent = text;
    return div.innerHTML;
}

function toggleMobileMenu() {
    const navLinks = document.querySelector('.nav-links');
    if (navLinks) {
        navLinks.classList.toggle('active');
    }
}
