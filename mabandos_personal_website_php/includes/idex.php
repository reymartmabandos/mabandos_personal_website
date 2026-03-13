
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Raymart Mabandos | Portfolio</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        window.tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        'brand': '#10b981',
                        'dark-bg': '#020617',
                    }
                }
            }
        }
    </script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        html {
            scroll-behavior: smooth;
        }

        body { 
            font-family: 'Plus Jakarta Sans', sans-serif; 
            background-color: #020617; 
        }

        .glass-card {
            background: rgba(15, 23, 42, 0.4);
            backdrop-filter: blur(12px);
            border: 1px solid rgba(255, 255, 255, 0.05);
        }

        .nav-link.active {
            color: #10b981;
        }

        a, button {
            outline: none;
        }
    </style>
</head>
<body class="text-slate-300 antialiased">

    <!-- Navigation -->
    <header class="fixed top-0 w-full z-50 bg-dark-bg/80 backdrop-blur-md border-b border-white/5">
        <div class="max-w-6xl mx-auto px-6 py-4 flex justify-between items-center">
            <a href="#" class="text-xl font-bold text-white tracking-tight">
                Raymart<span class="text-brand">.</span>
            </a>
            <nav class="hidden sm:flex space-x-8 text-xs font-bold uppercase tracking-widest">
                <a href="#home" class="nav-link hover:text-brand transition-colors">Home</a>
                <a href="#about" class="nav-link hover:text-brand transition-colors">About</a>
                <a href="#contact" class="nav-link hover:text-brand transition-colors">Contact</a>
            </nav>
        </div>
    </header>

    <main class="max-w-6xl mx-auto px-6">
        
        <!-- Hero Section -->
        <section id="home" class="min-h-screen flex flex-col justify-center pt-20">
            <div class="grid md:grid-cols-2 gap-12 items-center">
                <div class="order-2 md:order-1">
                    <h1 class="text-5xl md:text-7xl font-extrabold text-white mb-6 leading-tight">
                        Reymart B. Mabandos
                    </h1>
                    <p class="text-lg text-slate-400 mb-10 leading-relaxed max-w-md">
                        I am an introverted person who really values my quiet time and peace. I can be a bit lazy sometimes because I love to relax and take it easy. Even so, I am a very friendly person who is always kind to others.
                    </p>
                </div>

                <!-- Picture Section -->
                <div class="order-1 md:order-2 flex justify-center">
                    <div class="relative">
                        <div class="absolute inset-0 bg-brand/20 rounded-[3rem] blur-3xl"></div>
                        <div class="relative w-64 h-80 md:w-80 md:h-[450px] overflow-hidden rounded-[2.5rem] border border-white/10 glass-card">
                            <img 
                                src="3449d7c4-e066-4f2e-ae2b-f32f75de1be4.jpeg" 
                                alt="Raymart Mabandos" 
                                class="w-full h-full object-cover"
                                onerror="this.src='https://via.placeholder.com/400x600?text=RM'"
                            >
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- About Section -->
        <section id="about" class="py-24 border-t border-white/5">
            <div class="max-w-3xl">
                <h2 class="text-xs font-bold text-brand uppercase tracking-[0.3em] mb-4">Behind the Code</h2>
                <h3 class="text-3xl md:text-4xl font-bold text-white mb-6">A quiet mind for a <span class="italic font-serif">noisy</span> world.</h3>
                
                <div class="space-y-6 text-slate-400 leading-relaxed text-lg">
                    <p>
                        I am a quiet person who really enjoys spending time alone. I’m naturally introverted, so I like staying in my own space where it is peaceful and calm. Sometimes, I can be a little lazy because I prefer to relax and take things slow rather than rushing around. I believe in enjoying my downtime and not making life more stressful than it needs to be.
                    </p>
                    <p>
                        Even though I am reserved, I am a very friendly person. I might not talk a lot at first, but I always try to be kind and welcoming to everyone I meet. I enjoy being easygoing and getting along with others in my own quiet way. I don't need to be the center of attention to show people that I care and have a good heart.
                    </p>
                </div>
            </div>
        </section>

        <!-- Contact Section -->
        <section id="contact" class="py-24">
            <div class="glass-card rounded-[3rem] p-12 text-center border-brand/10">
                <h2 class="text-3xl md:text-4xl font-bold text-white mb-4">Contacts</h2>
                <p class="text-slate-500 mb-10 max-w-md mx-auto">I'm always available so feel free to contact me!</p>
                
                <div class="flex flex-col md:flex-row gap-6 justify-center items-center">
                        <i class="fas fa-envelope"></i>
                        raymartmabandos@gmail.com
                    </a>
                        <i class="fas fa-phone text-brand"></i>
                        0948 461 5501
                    </a>
                </div>
            </div>
        </section>

    </main>

    <footer class="py-12 text-center text-[10px] text-slate-600 font-bold uppercase tracking-[0.4em]">
        &copy; 2025 Raymart Mabandos • Built for the quiet achievers.
    </footer>

    <script>
        // Simple Scroll Spy for Navbar
        window.addEventListener('scroll', () => {
            const sections = document.querySelectorAll('section');
            const navLinks = document.querySelectorAll('.nav-link');
            
            let current = '';
            
            sections.forEach(section => {
                const sectionTop = section.offsetTop;
                if (window.pageYOffset >= sectionTop - 150) {
                    current = section.getAttribute('id');
                }
            });

            navLinks.forEach(link => {
                link.classList.remove('active');
                if (link.getAttribute('href').includes(current)) {
                    link.classList.add('active');
                }
            });
        });
    </script>

</body>
</html>