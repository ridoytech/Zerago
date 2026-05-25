import './bootstrap';

// resources/js/app.js

document.addEventListener('DOMContentLoaded', function () {
    const toggleBtn = document.getElementById('menuToggle');
    const mobileMenu = document.getElementById('mobileMenu');
    const iconMenu = document.getElementById('iconMenu');
    const iconClose = document.getElementById('iconClose');

    if (toggleBtn && mobileMenu && iconMenu && iconClose) {
        toggleBtn.addEventListener('click', function () {
            // মেনু অন/অফ টগল
            mobileMenu.classList.toggle('hidden');
            
            // আইকন শো/হাইড টগল করা (একটা হাইড হলে অন্যটা অটো শো হবে)
            iconMenu.classList.toggle('hidden');
            iconClose.classList.toggle('hidden');
        });

        // মেনুর কোনো লিংকে ক্লিক করলে যেন মেনু অটো বন্ধ হয়ে যায়
        const mobileLinks = mobileMenu.querySelectorAll('a');
        mobileLinks.forEach(link => {
            link.addEventListener('click', function() {
                // মেনু বন্ধ করা
                mobileMenu.classList.add('hidden');
                
                // আবার হ্যামবার্গার আইকন ফিরিয়ে আনা এবং ক্রস আইকন লুকানো
                iconMenu.classList.remove('hidden');
                iconClose.classList.add('hidden');
            });
        });
    }
});








document.addEventListener('DOMContentLoaded', function () {
    const steps = document.querySelectorAll('.form-step');
    const indicators = document.querySelectorAll('.step-indicator');
    const lines = document.querySelectorAll('.step-line');
    const btnNext = document.getElementById('btnNext');
    const btnPrev = document.getElementById('btnPrev');
    const btnSubmit = document.getElementById('btnSubmit');

    let currentStep = 0;

    function updateForm() {
        // Show/Hide steps
        steps.forEach((step, index) => {
            step.classList.toggle('hidden', index !== currentStep);
        });

        // Update indicators
        indicators.forEach((indicator, index) => {
            const circle = indicator.querySelector('.step-circle');
            const label = indicator.querySelector('.step-label');
            const title = indicator.querySelector('p.text-base');

            if (index === currentStep) {
                // Current step
                indicator.classList.remove('opacity-60');
                circle.className = 'step-circle h-12 w-12 rounded-lg bg-zblue text-white flex items-center justify-center font-black shadow-sm text-lg transition-colors';
                label.className = 'text-[11px] font-extrabold uppercase tracking-widest text-zblue step-label';
                if(title) title.className = 'font-bold text-zink text-base mt-0.5';
            } else if (index < currentStep) {
                // Completed step
                indicator.classList.remove('opacity-60');
                circle.innerHTML = '<i data-lucide="check" class="h-6 w-6"></i>'; // Needs Lucide redraw if you want icon
                circle.className = 'step-circle h-12 w-12 rounded-lg bg-zblue text-white flex items-center justify-center font-black shadow-sm text-lg transition-colors';
                label.className = 'text-[11px] font-extrabold uppercase tracking-widest text-zblue step-label';
                if(title) title.className = 'font-bold text-zink text-base mt-0.5';
            } else {
                // Future step
                indicator.classList.add('opacity-60');
                circle.innerHTML = index + 1;
                circle.className = 'step-circle h-12 w-12 rounded-lg bg-zalt border-2 border-zborder text-zmute flex items-center justify-center font-black text-lg transition-colors';
                label.className = 'text-[11px] font-extrabold uppercase tracking-widest text-zmute step-label';
                if(title) title.className = 'font-bold text-zmute text-base mt-0.5';
            }
        });

        // Update lines
        lines.forEach((line, index) => {
            if (index < currentStep) {
                line.className = 'h-0.5 flex-1 bg-zblue/20 min-w-[20px] step-line';
            } else {
                line.className = 'h-0.5 flex-1 bg-zborder min-w-[20px] step-line';
            }
        });

        // Re-initialize lucide icons for checkmarks
        if(window.lucide) {
            lucide.createIcons();
        }

        // Button visibility
        if (currentStep === 0) {
            btnPrev.classList.add('hidden');
        } else {
            btnPrev.classList.remove('hidden');
        }

        if (currentStep === steps.length - 1) {
            btnNext.classList.add('hidden');
            btnSubmit.classList.remove('hidden');
        } else {
            btnNext.classList.remove('hidden');
            btnSubmit.classList.add('hidden');
        }
    }

    if (btnNext) {
        btnNext.addEventListener('click', () => {
            if (currentStep < steps.length - 1) {
                currentStep++;
                updateForm();
            }
        });
    }

    if (btnPrev) {
        btnPrev.addEventListener('click', () => {
            if (currentStep > 0) {
                currentStep--;
                updateForm();
            }
        });
    }

    // Initialize first step
    updateForm();
});