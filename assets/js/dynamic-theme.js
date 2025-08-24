// 🎨 Dynamic Theme System - TheaterPro
// Handles dynamic color changes, theme switching, and interactive elements

class DynamicThemeManager {
    constructor() {
        this.currentTheme = 'purple';
        this.themes = ['purple', 'pink', 'blue', 'green', 'orange'];
        this.autoChangeInterval = null;
        this.isAutoChanging = false;
        this.userInteractions = 0;
        this.lastInteraction = Date.now();
        
        this.init();
    }

    init() {
        this.setupEventListeners();
        this.startAutoThemeChange();
        this.setupDynamicElements();
        this.setupParallaxEffects();
        this.setupMouseTracking();
        this.setupTimeBasedChanges();
    }

    // 🎨 Theme Management
    setTheme(theme) {
        if (!this.themes.includes(theme)) return;
        
        document.body.classList.remove(`theme-${this.currentTheme}`);
        document.body.classList.add(`theme-${theme}`);
        this.currentTheme = theme;
        
        // Trigger theme change event
        this.triggerThemeChange(theme);
        
        // Update localStorage
        localStorage.setItem('theaterpro-theme', theme);
    }

    cycleTheme() {
        const currentIndex = this.themes.indexOf(this.currentTheme);
        const nextIndex = (currentIndex + 1) % this.themes.length;
        this.setTheme(this.themes[nextIndex]);
    }

    startAutoThemeChange() {
        this.isAutoChanging = true;
        this.autoChangeInterval = setInterval(() => {
            if (this.userInteractions < 3) { // Only auto-change if user is not very active
                this.cycleTheme();
            }
        }, 30000); // Change every 30 seconds
    }

    stopAutoThemeChange() {
        this.isAutoChanging = false;
        if (this.autoChangeInterval) {
            clearInterval(this.autoChangeInterval);
        }
    }

    // 🎭 Dynamic Element Setup
    setupDynamicElements() {
        // Add dynamic classes to elements
        this.addDynamicClasses();
        
        // Setup show cards
        this.setupShowCards();
        
        // Setup buttons
        this.setupButtons();
        
        // Setup form elements
        this.setupFormElements();
        
        // Setup navigation
        this.setupNavigation();
    }

    addDynamicClasses() {
        // Add dynamic classes to existing elements
        document.querySelectorAll('.card, .show-card').forEach(card => {
            card.classList.add('dynamic-card');
        });

        document.querySelectorAll('button, .btn').forEach(btn => {
            btn.classList.add('dynamic-btn');
        });

        document.querySelectorAll('input, select, textarea').forEach(input => {
            input.classList.add('dynamic-input');
        });

        document.querySelectorAll('nav').forEach(nav => {
            nav.classList.add('dynamic-nav');
        });

        document.querySelectorAll('nav a').forEach(link => {
            link.classList.add('dynamic-nav-item');
        });
    }

    setupShowCards() {
        document.querySelectorAll('.show-card, .show-card-dynamic').forEach(card => {
            // Add hover effects
            card.addEventListener('mouseenter', () => {
                this.addFloatingEffect(card);
            });

            card.addEventListener('mouseleave', () => {
                this.removeFloatingEffect(card);
            });

            // Add click effects
            card.addEventListener('click', () => {
                this.addClickEffect(card);
            });
        });
    }

    setupButtons() {
        document.querySelectorAll('.dynamic-btn').forEach(btn => {
            // Add ripple effect
            btn.addEventListener('click', (e) => {
                this.createRippleEffect(e, btn);
            });

            // Add hover glow
            btn.addEventListener('mouseenter', () => {
                btn.classList.add('dynamic-glow');
            });

            btn.addEventListener('mouseleave', () => {
                btn.classList.remove('dynamic-glow');
            });
        });
    }

    setupFormElements() {
        document.querySelectorAll('.dynamic-input').forEach(input => {
            // Add focus effects
            input.addEventListener('focus', () => {
                this.addFocusEffect(input);
            });

            input.addEventListener('blur', () => {
                this.removeFocusEffect(input);
            });

            // Add typing effects
            input.addEventListener('input', () => {
                this.addTypingEffect(input);
            });
        });
    }

    setupNavigation() {
        document.querySelectorAll('.dynamic-nav-item').forEach(item => {
            // Add active state
            if (item.href === window.location.href) {
                item.classList.add('active');
            }

            // Add hover effects
            item.addEventListener('mouseenter', () => {
                this.addNavHoverEffect(item);
            });

            item.addEventListener('mouseleave', () => {
                this.removeNavHoverEffect(item);
            });
        });
    }

    // 🌟 Visual Effects
    addFloatingEffect(element) {
        element.style.animation = 'dynamic-float 2s ease-in-out infinite';
    }

    removeFloatingEffect(element) {
        element.style.animation = '';
    }

    addClickEffect(element) {
        element.classList.add('dynamic-scale-in');
        setTimeout(() => {
            element.classList.remove('dynamic-scale-in');
        }, 300);
    }

    createRippleEffect(event, element) {
        const ripple = document.createElement('span');
        const rect = element.getBoundingClientRect();
        const size = Math.max(rect.width, rect.height);
        const x = event.clientX - rect.left - size / 2;
        const y = event.clientY - rect.top - size / 2;

        ripple.style.cssText = `
            position: absolute;
            width: ${size}px;
            height: ${size}px;
            left: ${x}px;
            top: ${y}px;
            background: rgba(255, 255, 255, 0.3);
            border-radius: 50%;
            transform: scale(0);
            animation: ripple 0.6s linear;
            pointer-events: none;
        `;

        element.appendChild(ripple);

        setTimeout(() => {
            ripple.remove();
        }, 600);
    }

    addFocusEffect(element) {
        element.classList.add('dynamic-glow');
        element.style.transform = 'translateY(-2px)';
    }

    removeFocusEffect(element) {
        element.classList.remove('dynamic-glow');
        element.style.transform = '';
    }

    addTypingEffect(element) {
        element.style.borderColor = 'var(--current-accent)';
        setTimeout(() => {
            element.style.borderColor = '';
        }, 1000);
    }

    addNavHoverEffect(element) {
        element.style.transform = 'translateY(-2px) scale(1.05)';
    }

    removeNavHoverEffect(element) {
        element.style.transform = '';
    }

    // 🎪 Parallax Effects
    setupParallaxEffects() {
        window.addEventListener('scroll', () => {
            this.updateParallaxElements();
        });

        // Add parallax elements
        this.addParallaxElements();
    }

    addParallaxElements() {
        // Add floating shapes
        this.createFloatingShapes();
        
        // Add parallax backgrounds
        this.createParallaxBackgrounds();
    }

    createFloatingShapes() {
        const shapes = ['🎭', '🎫', '🎪', '🌟', '✨', '💫'];
        const container = document.createElement('div');
        container.className = 'floating-shapes-container';
        container.style.cssText = `
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            pointer-events: none;
            z-index: -1;
            overflow: hidden;
        `;

        for (let i = 0; i < 15; i++) {
            const shape = document.createElement('div');
            shape.textContent = shapes[Math.floor(Math.random() * shapes.length)];
            shape.style.cssText = `
                position: absolute;
                font-size: ${Math.random() * 2 + 1}rem;
                opacity: ${Math.random() * 0.3 + 0.1};
                animation: float ${Math.random() * 10 + 10}s linear infinite;
                left: ${Math.random() * 100}%;
                top: ${Math.random() * 100}%;
            `;
            container.appendChild(shape);
        }

        document.body.appendChild(container);
    }

    createParallaxBackgrounds() {
        const sections = document.querySelectorAll('section');
        sections.forEach((section, index) => {
            if (index % 2 === 0) {
                section.style.backgroundAttachment = 'fixed';
                section.style.backgroundSize = 'cover';
            }
        });
    }

    updateParallaxElements() {
        const scrolled = window.pageYOffset;
        const parallaxElements = document.querySelectorAll('[data-parallax]');
        
        parallaxElements.forEach(element => {
            const speed = element.dataset.parallax || 0.5;
            const yPos = -(scrolled * speed);
            element.style.transform = `translateY(${yPos}px)`;
        });
    }

    // 🖱️ Mouse Tracking
    setupMouseTracking() {
        document.addEventListener('mousemove', (e) => {
            this.updateMouseEffects(e);
        });

        document.addEventListener('click', () => {
            this.userInteractions++;
            this.lastInteraction = Date.now();
            
            // Stop auto-changing if user is active
            if (this.userInteractions > 5) {
                this.stopAutoThemeChange();
            }
        });
    }

    updateMouseEffects(event) {
        // Create mouse trail effect
        this.createMouseTrail(event);
        
        // Update cursor effects
        this.updateCursorEffects(event);
    }

    createMouseTrail(event) {
        const trail = document.createElement('div');
        trail.style.cssText = `
            position: fixed;
            width: 4px;
            height: 4px;
            background: var(--current-accent);
            border-radius: 50%;
            pointer-events: none;
            z-index: 9999;
            left: ${event.clientX}px;
            top: ${event.clientY}px;
            animation: fadeOut 1s linear forwards;
        `;

        document.body.appendChild(trail);

        setTimeout(() => {
            trail.remove();
        }, 1000);
    }

    updateCursorEffects(event) {
        // Add glow effect to elements under cursor
        const element = document.elementFromPoint(event.clientX, event.clientY);
        if (element && element.classList.contains('dynamic-card')) {
            element.style.boxShadow = '0 0 30px rgba(139, 92, 246, 0.3)';
        }
    }

    // ⏰ Time-Based Changes
    setupTimeBasedChanges() {
        // Change theme based on time of day
        this.updateTimeBasedTheme();
        
        // Update every hour
        setInterval(() => {
            this.updateTimeBasedTheme();
        }, 3600000);
    }

    updateTimeBasedTheme() {
        const hour = new Date().getHours();
        let theme = 'purple';

        if (hour >= 6 && hour < 12) {
            theme = 'blue'; // Morning
        } else if (hour >= 12 && hour < 18) {
            theme = 'green'; // Afternoon
        } else if (hour >= 18 && hour < 22) {
            theme = 'orange'; // Evening
        } else {
            theme = 'purple'; // Night
        }

        if (!this.isAutoChanging) {
            this.setTheme(theme);
        }
    }

    // 🎭 Event Handling
    setupEventListeners() {
        // Theme change buttons
        document.addEventListener('click', (e) => {
            if (e.target.matches('[data-theme]')) {
                const theme = e.target.dataset.theme;
                this.setTheme(theme);
            }
        });

        // Keyboard shortcuts
        document.addEventListener('keydown', (e) => {
            if (e.ctrlKey && e.key === 't') {
                e.preventDefault();
                this.cycleTheme();
            }
        });

        // Window events
        window.addEventListener('resize', () => {
            this.updateResponsiveElements();
        });

        window.addEventListener('focus', () => {
            this.resumeAnimations();
        });

        window.addEventListener('blur', () => {
            this.pauseAnimations();
        });
    }

    // 📱 Responsive Updates
    updateResponsiveElements() {
        const isMobile = window.innerWidth < 768;
        
        document.querySelectorAll('.dynamic-card').forEach(card => {
            if (isMobile) {
                card.style.margin = '0.5rem';
            } else {
                card.style.margin = '';
            }
        });
    }

    // ⏸️ Animation Control
    pauseAnimations() {
        document.body.style.setProperty('--duration-normal', '0s');
        document.body.style.setProperty('--duration-slow', '0s');
    }

    resumeAnimations() {
        document.body.style.removeProperty('--duration-normal');
        document.body.style.removeProperty('--duration-slow');
    }

    // 🎨 Theme Change Events
    triggerThemeChange(theme) {
        // Dispatch custom event
        const event = new CustomEvent('themeChange', {
            detail: { theme, timestamp: Date.now() }
        });
        document.dispatchEvent(event);

        // Update meta theme color
        this.updateMetaThemeColor(theme);
        
        // Update favicon
        this.updateFavicon(theme);
    }

    updateMetaThemeColor(theme) {
        const metaThemeColor = document.querySelector('meta[name="theme-color"]');
        if (metaThemeColor) {
            const colors = {
                purple: '#8b5cf6',
                pink: '#ec4899',
                blue: '#3b82f6',
                green: '#10b981',
                orange: '#f59e0b'
            };
            metaThemeColor.setAttribute('content', colors[theme] || colors.purple);
        }
    }

    updateFavicon(theme) {
        // This would update favicon based on theme
        // Implementation depends on your favicon setup
    }

    // 🎪 Public Methods
    getCurrentTheme() {
        return this.currentTheme;
    }

    getAvailableThemes() {
        return [...this.themes];
    }

    toggleAutoChange() {
        if (this.isAutoChanging) {
            this.stopAutoThemeChange();
        } else {
            this.startAutoThemeChange();
        }
    }

    // 🎭 Performance Optimization
    optimizePerformance() {
        // Throttle mouse events
        this.throttleMouseEvents();
        
        // Debounce scroll events
        this.debounceScrollEvents();
        
        // Use requestAnimationFrame for smooth animations
        this.useRequestAnimationFrame();
    }

    throttleMouseEvents() {
        let ticking = false;
        
        const updateMouseEffects = (e) => {
            if (!ticking) {
                requestAnimationFrame(() => {
                    this.updateMouseEffects(e);
                    ticking = false;
                });
                ticking = true;
            }
        };

        document.removeEventListener('mousemove', this.updateMouseEffects);
        document.addEventListener('mousemove', updateMouseEffects);
    }

    debounceScrollEvents() {
        let scrollTimeout;
        
        const debouncedScroll = () => {
            clearTimeout(scrollTimeout);
            scrollTimeout = setTimeout(() => {
                this.updateParallaxElements();
            }, 16); // ~60fps
        };

        window.removeEventListener('scroll', this.updateParallaxElements);
        window.addEventListener('scroll', debouncedScroll);
    }

    useRequestAnimationFrame() {
        // Use RAF for smooth animations
        const animate = () => {
            // Update any continuous animations here
            requestAnimationFrame(animate);
        };
        requestAnimationFrame(animate);
    }
}

// 🎭 Initialize Dynamic Theme Manager
document.addEventListener('DOMContentLoaded', () => {
    window.dynamicTheme = new DynamicThemeManager();
    
    // Load saved theme
    const savedTheme = localStorage.getItem('theaterpro-theme');
    if (savedTheme) {
        window.dynamicTheme.setTheme(savedTheme);
    }
    
    // Add CSS animations
    const style = document.createElement('style');
    style.textContent = `
        @keyframes ripple {
            to {
                transform: scale(4);
                opacity: 0;
            }
        }
        
        @keyframes fadeOut {
            to {
                opacity: 0;
                transform: scale(0);
            }
        }
        
        @keyframes float {
            0%, 100% { transform: translateY(0px) rotate(0deg); }
            50% { transform: translateY(-20px) rotate(180deg); }
        }
    `;
    document.head.appendChild(style);
});

// 🌟 Export for use in other modules
if (typeof module !== 'undefined' && module.exports) {
    module.exports = DynamicThemeManager;
}
