        const canvas = document.getElementById('starfield');
        const ctx = canvas.getContext('2d');
        canvas.width = parent.innerWidth;
        canvas.height = window.innerHeight;
        
        const centerX = canvas.width / 2;
        const centerY = canvas.height / 2;
        const stars = [];
        const numStars = 300;
        const speed = (isMobileDevice()) ? 0.5 : 2;
        const starColors = ['#fec937', '#781620', '#f05960', '#ffffff'];
        
        class Star {
            constructor() {
                this.color = starColors[Math.floor(Math.random() * starColors.length)];
                this.reset();
            }
            
            reset() {
                this.x = Math.random() * canvas.width - centerX;
                this.y = Math.random() * canvas.height - centerY;
                this.z = Math.random() * canvas.width;
                this.rotation = Math.random() * Math.PI * 2;
                this.rotationSpeed = (Math.random() - 0.5) * 0.1;
            }
            
            update() {
                this.z -= speed;
                this.rotation += this.rotationSpeed;
                
                if (this.z <= 0) {
                    this.reset();
                    this.z = canvas.width;
                }
            }
            
            draw() {
                const sx = (this.x / this.z) * canvas.width + centerX;
                const sy = (this.y / this.z) * canvas.height + centerY;
                
                const size = (1 - this.z / canvas.width) * 10;
                
                if (sx < 0 || sx > canvas.width || sy < 0 || sy > canvas.height) {
                    this.reset();
                    return;
                }
                
                const brightness = (1 - this.z / canvas.width);
                const alpha = Math.min(brightness * 2, 1);
                
                ctx.save();
                ctx.translate(sx, sy);
                ctx.rotate(this.rotation);
                
                ctx.beginPath();
                ctx.moveTo(0, -size);
                ctx.lineTo(size * 0.866, size * 0.5);
                ctx.lineTo(-size * 0.866, size * 0.5);
                ctx.closePath();
                
                ctx.fillStyle = this.color;
                ctx.globalAlpha = alpha;
                ctx.fill();
                ctx.globalAlpha = 1;
                
                ctx.restore();
            }
        }
        
        for (let i = 0; i < numStars; i++) {
            stars.push(new Star());
        }
        
        function animate() {
            ctx.fillStyle = '#333333';
            ctx.fillRect(0, 0, canvas.width, canvas.height);
            
            stars.forEach(star => {
                star.update();
                star.draw();
            });
            
            requestAnimationFrame(animate);
        }
        
        animate();
        
        window.addEventListener('resize', () => {
            canvas.width = window.innerWidth;
            canvas.height = window.innerHeight;
        });
        function isMobileDevice() {
            // Checks if the device primary pointer is a touchscreen
            return window.matchMedia("(pointer: coarse)").matches;
        }

        const spriteElement = document.getElementById('butterfly');

        const frameWidth = 320;
        const totalFrames = 21;
        let currentFrame = 0;
        let direction = 'fwd';

        function animateSprite() {
            let positionX = -(currentFrame * frameWidth);
            spriteElement.style.backgroundPosition = `${positionX}px 0px`;

            if (direction === 'fwd') {
                currentFrame++;
                if (currentFrame >= totalFrames) {
                    currentFrame = totalFrames - 1;
                    direction = 'rev';
                }
            } else {
                currentFrame--;
                if (currentFrame < 0) {
                    currentFrame = 0;
                    direction = 'fwd';
                }
            }
        }

        setInterval(animateSprite, 30);