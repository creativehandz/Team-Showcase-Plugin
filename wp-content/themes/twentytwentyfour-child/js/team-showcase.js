/**
 * Team Showcase JavaScript functionality
 * Handles interactive features for team member pages
 */

// Use vanilla JavaScript instead of jQuery for better compatibility
document.addEventListener('DOMContentLoaded', function() {
    
    /**
     * Enhanced Read More/Read Less functionality with animations
     */
    function initReadMore() {
        // Enhanced bio toggle for shortcode content
        initBioToggles();
        
        // Legacy bio content support
        const bioContent = document.querySelector('.bio-content');
        if (bioContent && bioContent.offsetHeight > 100) {
            const readMoreBtn = document.createElement('button');
            readMoreBtn.className = 'read-more-btn';
            readMoreBtn.textContent = 'Read More';
            
            bioContent.classList.add('collapsed');
            bioContent.parentNode.insertBefore(readMoreBtn, bioContent.nextSibling);
            
            readMoreBtn.addEventListener('click', function() {
                if (bioContent.classList.contains('collapsed')) {
                    bioContent.classList.remove('collapsed');
                    this.textContent = 'Read Less';
                } else {
                    bioContent.classList.add('collapsed');
                    this.textContent = 'Read More';
                    // Scroll back to the top of the bio
                    bioContent.scrollIntoView({ behavior: 'smooth', block: 'start' });
                }
            });
        }
    }

    /**
     * Initialize bio toggles with vanilla JavaScript
     */
    function initBioToggles() {
        // Set up event delegation for bio toggles
        document.addEventListener('click', function(e) {
            if (e.target.classList.contains('bio-toggle') || e.target.closest('.bio-toggle')) {
                var button = e.target.classList.contains('bio-toggle') ? 
                            e.target : e.target.closest('.bio-toggle');
                
                // Only handle if not already handled by plugin
                if (button.getAttribute('data-handler-assigned') !== 'plugin') {
                    e.preventDefault();
                    e.stopPropagation();
                    button.setAttribute('data-handler-assigned', 'theme');
                    handleBioToggle(button);
                }
            }
        });
        
        // Initialize existing bio toggles on page load
        var existingToggles = document.querySelectorAll('.bio-toggle');
        existingToggles.forEach(function(button) {
            button.setAttribute('aria-expanded', 'false');
        });
    }

    /**
     * Handle bio toggle with smooth animations
     */
    function handleBioToggle(button) {
        console.log('🔘 Bio Toggle Clicked (Theme)');
        
        var container = button.closest('.bio-container');
        var remaining = container.querySelector('.bio-remaining');
        var readMore = button.querySelector('.read-more');
        var readLess = button.querySelector('.read-less');
        var isExpanded = button.getAttribute('aria-expanded') === 'true';
        
        // Prevent multiple rapid clicks
        if (button.hasAttribute('data-processing')) {
            console.log('⚠️ Toggle already processing (Theme), ignoring click');
            return;
        }
        
        button.setAttribute('data-processing', 'true');
        
        console.log('📊 Toggle State (Theme):', {
            isExpanded: isExpanded,
            remainingElement: remaining,
            remainingText: remaining ? remaining.textContent : 'NOT FOUND',
            remainingDisplay: remaining ? remaining.style.display : 'N/A',
            containerHTML: container ? container.innerHTML : 'NO CONTAINER'
        });
        
        if (isExpanded) {
            console.log('📉 Collapsing bio (Theme)...');
            // Collapse
            remaining.classList.remove('expanded');
            readMore.style.display = 'inline';
            readLess.style.display = 'none';
            button.setAttribute('aria-expanded', 'false');
            
            // Hide after animation
            setTimeout(function() {
                if (button.getAttribute('aria-expanded') === 'false') {
                    remaining.style.display = 'none';
                    console.log('✅ Bio collapsed and hidden (Theme)');
                }
                button.removeAttribute('data-processing');
            }, 300);
        } else {
            console.log('📈 Expanding bio (Theme)...');
            console.log('📄 Full remaining text (Theme):', remaining.textContent);
            console.log('🎯 Text length (Theme):', remaining.textContent.length);
            
            // Expand
            remaining.style.display = 'inline';
            
            // Force reflow then add expanded class
            remaining.offsetHeight;
            remaining.classList.add('expanded');
            
            readMore.style.display = 'none';
            readLess.style.display = 'inline';
            button.setAttribute('aria-expanded', 'true');
            
            setTimeout(function() {
                button.removeAttribute('data-processing');
            }, 300);
            
            console.log('✅ Bio expanded (Theme), final state:', {
                display: remaining.style.display,
                hasExpandedClass: remaining.classList.contains('expanded'),
                opacity: window.getComputedStyle(remaining).opacity,
                transform: window.getComputedStyle(remaining).transform,
                visibleText: remaining.textContent
            });
        }
    }
    
    /**
     * Enhanced Image modal functionality for all team images
     */
    function initImageModal() {
        console.log('🖼️ Initializing Image Modals...');
        
        // Target multiple selectors for team photos
        const selectors = [
            '.team-member-photo img',        // Individual team member pages
            '.team-member-photo',           // Direct photo elements
            '.team-member-card img',        // Shortcode card images
            '.team-showcase-grid img'       // Grid layout images
        ];
        
        selectors.forEach(function(selector) {
            const images = document.querySelectorAll(selector);
            console.log('🔍 Found ' + images.length + ' images with selector: ' + selector);
            
            images.forEach(function(img, index) {
                // Skip if already has modal handler
                if (img.hasAttribute('data-modal-enabled')) {
                    return;
                }
                
                img.setAttribute('data-modal-enabled', 'true');
                img.style.cursor = 'pointer';
                img.title = 'Click to view larger image';
                
                console.log('📷 Setting up modal for image ' + (index + 1) + ':', img.src);
                
                img.addEventListener('click', function(e) {
                    e.preventDefault();
                    e.stopPropagation();
                    
                    console.log('🖱️ Image clicked, creating modal...');
                    
                    const imgSrc = this.src || this.getAttribute('src');
                    const imgAlt = this.alt || this.getAttribute('alt') || 'Team member photo';
                    
                    // Create modal overlay
                    const modal = document.createElement('div');
                    modal.className = 'image-modal-overlay';
                    modal.style.cssText = `
                        position: fixed;
                        top: 0;
                        left: 0;
                        width: 100%;
                        height: 100%;
                        background: rgba(0, 0, 0, 0.9);
                        display: flex;
                        justify-content: center;
                        align-items: center;
                        z-index: 10000;
                        cursor: pointer;
                        opacity: 0;
                        transition: opacity 0.3s ease;
                    `;
                    
                    const modalContent = document.createElement('div');
                    modalContent.style.cssText = `
                        position: relative; 
                        max-width: 90%; 
                        max-height: 90%;
                        transform: scale(0.8);
                        transition: transform 0.3s ease;
                    `;
                    
                    const img = document.createElement('img');
                    img.src = imgSrc;
                    img.alt = imgAlt;
                    img.style.cssText = `
                        max-width: 100%;
                        max-height: 100vh;
                        width: auto;
                        height: auto;
                        border-radius: 12px;
                        box-shadow: 0 8px 32px rgba(0, 0, 0, 0.5);
                        object-fit: contain;
                    `;
                    
                    const closeBtn = document.createElement('button');
                    closeBtn.innerHTML = '&times;';
                    closeBtn.setAttribute('aria-label', 'Close image modal');
                    closeBtn.style.cssText = `
                        position: absolute;
                        top: -15px;
                        right: -15px;
                        background: rgba(255, 255, 255, 0.95);
                        border: none;
                        border-radius: 50%;
                        width: 45px;
                        height: 45px;
                        font-size: 24px;
                        font-weight: bold;
                        cursor: pointer;
                        display: flex;
                        align-items: center;
                        justify-content: center;
                        color: #333;
                        box-shadow: 0 4px 12px rgba(0, 0, 0, 0.3);
                        transition: all 0.2s ease;
                        z-index: 10001;
                    `;
                    
                    // Close button hover effect
                    closeBtn.addEventListener('mouseenter', function() {
                        this.style.background = 'rgba(255, 255, 255, 1)';
                        this.style.transform = 'scale(1.1)';
                    });
                    
                    closeBtn.addEventListener('mouseleave', function() {
                        this.style.background = 'rgba(255, 255, 255, 0.95)';
                        this.style.transform = 'scale(1)';
                    });
                    
                    modalContent.appendChild(img);
                    modalContent.appendChild(closeBtn);
                    modal.appendChild(modalContent);
                    document.body.appendChild(modal);
                    
                    // Animate modal in
                    setTimeout(function() {
                        modal.style.opacity = '1';
                        modalContent.style.transform = 'scale(1)';
                    }, 10);
                    
                    // Close modal function
                    function closeModal() {
                        console.log('🔒 Closing modal...');
                        modal.style.opacity = '0';
                        modalContent.style.transform = 'scale(0.8)';
                        
                        setTimeout(function() {
                            if (modal.parentNode) {
                                modal.parentNode.removeChild(modal);
                            }
                        }, 300);
                    }
                    
                    // Close modal on overlay click
                    modal.addEventListener('click', function(e) {
                        if (e.target === modal) {
                            closeModal();
                        }
                    });
                    
                    // Close modal on close button click
                    closeBtn.addEventListener('click', function(e) {
                        e.stopPropagation();
                        closeModal();
                    });
                    
                    // Close modal on ESC key
                    const escHandler = function(e) {
                        if (e.key === 'Escape') {
                            closeModal();
                            document.removeEventListener('keydown', escHandler);
                        }
                    };
                    document.addEventListener('keydown', escHandler);
                    
                    console.log('✅ Modal created and displayed');
                });
            });
        });
        
        console.log('✅ Image modal initialization complete');
    }
                modalContent.appendChild(closeBtn);
                modal.appendChild(modalContent);
                document.body.appendChild(modal);
                
                // Close modal on click
                modal.addEventListener('click', function() {
                    modal.style.opacity = '0';
                    setTimeout(function() {
                        if (modal.parentNode) {
                            modal.parentNode.removeChild(modal);
                        }
                    }, 200);
                });
            });
            
            // Add cursor pointer to indicate clickable
            teamPhoto.style.cursor = 'pointer';
        });
    }
    
    /**
     * Smooth scroll for any anchor links
     */
    function initSmoothScroll() {
        const anchorLinks = document.querySelectorAll('a[href*="#"]');
        
        anchorLinks.forEach(function(link) {
            link.addEventListener('click', function(e) {
                const targetId = this.getAttribute('href');
                const target = document.querySelector(targetId);
                
                if (target) {
                    e.preventDefault();
                    target.scrollIntoView({ 
                        behavior: 'smooth', 
                        block: 'start' 
                    });
                }
            });
        });
    }
    
    /**
     * Department tab functionality
     */
    function initDepartmentTabs() {
        document.addEventListener('click', function(e) {
            if (e.target.classList.contains('department-tab')) {
                e.preventDefault();
                
                var tab = e.target;
                var wrapper = tab.closest('.team-showcase-filters');
                var department = tab.dataset.department;
                
                if (!wrapper) return;
                
                // Update tab active state
                wrapper.querySelectorAll('.department-tab').forEach(function(t) {
                    t.classList.remove('active');
                });
                tab.classList.add('active');
                
                // Update hidden field
                var departmentInput = wrapper.querySelector('input[name="department"]');
                if (departmentInput) {
                    departmentInput.value = department;
                }
                
                // If there's a form, trigger change for AJAX filtering
                var form = wrapper.querySelector('.filter-form');
                if (form && window.jQuery && window.jQuery.fn.debounce) {
                    // Use jQuery if available (for AJAX filtering)
                    window.jQuery(wrapper).trigger('filterchange');
                } else {
                    // Otherwise, submit the form normally
                    if (form) {
                        form.submit();
                    }
                }
            }
        });
    }
    
    /**
     * Initialize all functionality
     */
    initReadMore();
    initImageModal();
    initSmoothScroll();
    initDepartmentTabs();
    
    // Add loading animation fade-in effect
    const singleTeamMember = document.querySelector('.single-team-member');
    if (singleTeamMember) {
        singleTeamMember.style.opacity = '0';
        singleTeamMember.style.transition = 'opacity 0.5s';
        setTimeout(function() {
            singleTeamMember.style.opacity = '1';
        }, 100);
    }
});