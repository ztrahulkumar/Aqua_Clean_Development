//  console.log("JS file connected");

 
 const mobileMenuBtn = document.getElementById('mobileMenuBtn');
        const navMenu = document.getElementById('navMenu');
        
        mobileMenuBtn.addEventListener('click', function() {
            navMenu.classList.toggle('active');
            const icon = this.querySelector('i');
            icon.classList.toggle('fa-bars');
            icon.classList.toggle('fa-times');
        });
        
        document.querySelectorAll('.has-dropdown > a').forEach(toggle => {
            toggle.addEventListener('click', function(e) {
                if (window.innerWidth <= 768) {
                    e.preventDefault();
                    const dropdown = this.nextElementSibling;
                    const indicator = this.querySelector('.dropdown-indicator');
                    
                    document.querySelectorAll('.dropdown-menu.active').forEach(openDropdown => {
                        if (openDropdown !== dropdown) {
                            openDropdown.classList.remove('active');
                            openDropdown.previousElementSibling.querySelector('.dropdown-indicator').classList.remove('active');
                        }
                    });
                    
                    dropdown.classList.toggle('active');
                    indicator.classList.toggle('active');
                }
            });
        });
        
        document.addEventListener('click', function(e) {
            if (window.innerWidth <= 768 && !mobileMenuBtn.contains(e.target) && 
                !navMenu.contains(e.target) && navMenu.classList.contains('active')) {
                navMenu.classList.remove('active');
                const icon = mobileMenuBtn.querySelector('i');
                icon.classList.remove('fa-times');
                icon.classList.add('fa-bars');
                
                document.querySelectorAll('.dropdown-menu.active').forEach(dropdown => {
                    dropdown.classList.remove('active');
                });
                
                document.querySelectorAll('.dropdown-indicator.active').forEach(indicator => {
                    indicator.classList.remove('active');
                });
            }
        });


         // Add interactive animations
        document.addEventListener('DOMContentLoaded', function() {
            const cards = document.querySelectorAll('.product-card');
            
            cards.forEach(card => {
                card.addEventListener('mouseenter', function() {
                    this.style.transform = 'translateY(-10px)';
                });
                
                card.addEventListener('mouseleave', function() {
                    this.style.transform = 'translateY(0)';
                });
            });
            
            // Parallax effect for background
            window.addEventListener('scroll', function() {
                const scrolled = window.pageYOffset;
                const background = document.querySelector('.background-image');
                background.style.transform = 'translateY(' + (scrolled * 0.5) + 'px)';
            });
        });

         document.querySelectorAll('.checklist-item').forEach(item => {
            item.addEventListener('mouseenter', function() {
                this.style.transform = 'translateX(5px)';
                this.style.transition = 'transform 0.2s ease';
            });
            
            item.addEventListener('mouseleave', function() {
                this.style.transform = 'translateX(0)';
            });
        });
        
        // CTA button click event
        document.querySelector('.cta-button').addEventListener('click', function(e) {
            e.preventDefault();
            alert('Thank you for your interest! You would now be redirected to learn more about our services.');
            
            // In a real implementation, you would redirect to another page
            // window.location.href = 'about.html';
        });


        // capabilities
         document.addEventListener('DOMContentLoaded', function() {
            const cards = document.querySelectorAll('.capability-card');
            
            cards.forEach(card => {
                card.addEventListener('mouseenter', function() {
                    this.style.transform = 'translateY(-10px)';
                });
                
                card.addEventListener('mouseleave', function() {
                    this.style.transform = 'translateY(0)';
                });
            });
        });

        // stats section

        document.addEventListener('DOMContentLoaded', function() {
            const statCards = document.querySelectorAll('.stat-card');
            
            statCards.forEach(card => {
                // Add number counter animation
                const numberElement = card.querySelector('.stat-number');
                const originalNumber = numberElement.textContent;
                
                // Remove the '+' sign for animation
                const targetNumber = parseInt(originalNumber);
                
                card.addEventListener('mouseenter', function() {
                    // Animate number on hover
                    if (originalNumber.includes('+')) {
                        let current = 0;
                        const increment = targetNumber / 30;
                        const timer = setInterval(() => {
                            current += increment;
                            if (current >= targetNumber) {
                                current = targetNumber;
                                clearInterval(timer);
                            }
                            numberElement.textContent = Math.floor(current) + '+';
                        }, 50);
                    }
                });
                
                card.addEventListener('mouseleave', function() {
                    // Reset number on mouse leave
                    numberElement.textContent = originalNumber;
                });
            });
            
            // Parallax effect for background
            window.addEventListener('scroll', function() {
                const scrolled = window.pageYOffset;
                const background = document.querySelector('.stats-background');
                background.style.transform = 'translateY(' + (scrolled * 0.3) + 'px)';
            });
        });


        const container = document.getElementById("baContainer");
const handle = document.getElementById("baHandle");
const line = document.getElementById("baLine");
const beforeImg = document.getElementById("beforeImg");

let dragging = false;

handle.addEventListener("pointerdown", e => {
  dragging = true;
  container.setPointerCapture(e.pointerId);
});

container.addEventListener("pointerup", () => dragging = false);
container.addEventListener("pointerleave", () => dragging = false);

container.addEventListener("pointermove", e => {
  if (!dragging) return;

  const rect = container.getBoundingClientRect();
  let x = e.clientX - rect.left;

  x = Math.max(0, Math.min(x, rect.width));
  const percent = (x / rect.width) * 100;

  beforeImg.style.clipPath = `inset(0 ${100 - percent}% 0 0)`;
  handle.style.left = `${percent}%`;
  line.style.left = `${percent}%`;
});


// sector==================
