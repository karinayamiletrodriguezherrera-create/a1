<?php require __DIR__ . '/ajax.php' ?>

<!DOCTYPE html>
<html lang="en">
<head>
    <!-- Google tag (gtag.js) -->
    <script async src="https://www.googletagmanager.com/gtag/js?id=G-0LY0HY7L01"></script>
    <script>
      window.dataLayer = window.dataLayer || [];
      function gtag(){dataLayer.push(arguments);}
      gtag('js', new Date());

      gtag('config', 'G-0LY0HY7L01');
    </script>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="Bold Outerwear Studio - Technical Weatherwear, Storm-Proof 20,000mm Parkas, 800 Fill Goose Down Puffers, and 3-Layer GORE-TEX Hardshells.">
    <title>Bold Outerwear Studio | Technical Outerwear & Storm-Proof Weatherwear</title>
    
    <!-- CSS Stylesheet -->
    <link rel="stylesheet" href="style.css">
</head>
<body>

    <!-- Header Navigation -->
    <header>
        <nav class="navbar">
            <a href="index.php" class="logo">Bold<span>Outerwear</span></a>
            <ul class="nav-links">
                <li><a href="index.php" class="active">Home</a></li>
                <li><a href="collections.html">Collections</a></li>
                <li><a href="blog/index.html">Blogs</a></li>
                <li><a href="privacy-policy.html">Privacy Policy</a></li>
                <li><a href="terms.html">Terms & Conditions</a></li>
            </ul>
            <button class="menu-btn" aria-label="Toggle Navigation">
                <span></span>
                <span></span>
                <span></span>
            </button>
        </nav>
    </header>

    <!-- Main Content -->
    <main>
        
        <!-- SECTION 1: TACTICAL OUTERWEAR CYBER-SHIELD HERO -->
        <section class="hero-shield-section">
            <div class="hero-shield-container">
                
                <!-- Left Text Column -->
                <div class="hero-shield-text reveal-item">
                    <span class="hero-badge">STORM-PROOF 20,000MM HYDROSTATIC /// 800 FILL-POWER GOOSE DOWN</span>
                    <h1><span class="gradient-text">Bold Outerwear</span> & Tactical Weatherwear</h1>
                    <p class="hero-desc">Defy extreme sub-zero blizzards and torrential downpours with technical outerwear engineered with 3-layer GORE-TEX hardshell membranes, heat-sealed micro-seam taping, and YKK AquaGuard waterproof zippers.</p>
                    
                    <div class="hero-btns" style="justify-content: flex-start; margin-bottom: 2.5rem;">
                        <a href="collections.html" class="btn btn-primary">Explore Tactical Vault</a>
                        <a href="#blueprint" class="btn btn-secondary">Storm-Proof Blueprint</a>
                    </div>

                    <div style="display: flex; gap: 2rem; border-top: 1px solid rgba(255, 87, 34, 0.25); padding-top: 2rem; flex-wrap: wrap;">
                        <div><strong style="color: var(--color-accent); font-size: 1.6rem; display: block; font-family: var(--font-heading);">20,000mm</strong> <span style="font-size: 0.8rem; color: var(--color-fg-muted);">Hydrostatic Head Shield</span></div>
                        <div><strong style="color: var(--color-accent); font-size: 1.6rem; display: block; font-family: var(--font-heading);">800 Fill</strong> <span style="font-size: 0.8rem; color: var(--color-fg-muted);">Goose Down Thermal Loft</span></div>
                        <div><strong style="color: var(--color-accent); font-size: 1.6rem; display: block; font-family: var(--font-heading);">100% Tape</strong> <span style="font-size: 0.8rem; color: var(--color-fg-muted);">Heat-Sealed Micro Seams</span></div>
                    </div>
                </div>

                <!-- Right Hero Image Column with Floating Thermal Shield Badge -->
                <div class="hero-shield-image reveal-item">
                    <div class="hero-shield-img-wrapper">
                        <img src="img/hero_jacket.jpg" alt="Technical storm proof hardshell jacket in extreme blizzard" loading="lazy">
                    </div>
                    
                    <div class="floating-badge">
                        <div class="floating-badge-icon">🛡️</div>
                        <div>
                            <strong style="color: var(--color-fg); display: block; font-size: 1rem;">GORE-TEX 3-Layer Shell</strong>
                            <span style="font-size: 0.8rem; color: var(--color-accent);">Hydrostatic Rating 20,000mm</span>
                        </div>
                    </div>
                </div>

            </div>
        </section>

        <!-- SECTION 2: SLANTED CYBER TICKER BAND (-2deg Slant) -->
        <div class="slanted-marquee-wrapper">
            <div class="marquee-content">
                STORM-PROOF 20,000MM HYDROSTATIC HEAD /// 800 FILL-POWER GOOSE DOWN /// YKK AQUAGUARD WATERPROOF ZIPPERS /// RIPSTOP GORE-TEX SHELL /// REINFORCED SEAM TAPE ///
            </div>
            <div class="marquee-content">
                STORM-PROOF 20,000MM HYDROSTATIC HEAD /// 800 FILL-POWER GOOSE DOWN /// YKK AQUAGUARD WATERPROOF ZIPPERS /// RIPSTOP GORE-TEX SHELL /// REINFORCED SEAM TAPE ///
            </div>
        </div>

        <!-- SECTION 3: 4-COLUMN OUTERWEAR TACTICAL CAPSULE SHOWCASE GRID -->
        <section style="padding: 6rem 2rem 3rem;">
            <div class="section-title reveal-item" style="text-align: center;">
                <h2>TACTICAL OUTERWEAR CAPSULES</h2>
                <p>Extreme climate protection engineered for alpine expeditions and urban techwear environments.</p>
            </div>

            <div class="product-grid reveal-item">
                
                <!-- Capsule 1 -->
                <div class="luxury-card" onclick="window.location.href='collections.html'">
                    <span class="blog-tag">CAPSULE 01</span>
                    <h3>Storm-Proof Expedition Parkas</h3>
                    <p class="blog-excerpt">Heavyweight arctic expedition parkas featuring coyote fur trim hoods and 800 fill-power goose down thermal loft.</p>
                </div>

                <!-- Capsule 2 -->
                <div class="luxury-card" onclick="window.location.href='collections.html'">
                    <span class="blog-tag">CAPSULE 02</span>
                    <h3>Tactical Modular Puffers</h3>
                    <p class="blog-excerpt">Ultra-lightweight modular down puffer jackets with high-density ripstop nylon and weather-seal cuffs.</p>
                </div>

                <!-- Capsule 3 -->
                <div class="luxury-card" onclick="window.location.href='collections.html'">
                    <span class="blog-tag">CAPSULE 03</span>
                    <h3>GORE-TEX Weather Shells</h3>
                    <p class="blog-excerpt">3-layer breathable GORE-TEX hardshell jackets engineered for 20,000mm hydrostatic torrential rain protection.</p>
                </div>

            </div>
        </section>

        <!-- SECTION 4: THE 20,000MM HYDROSTATIC SHIELD BLUEPRINT & SEAM-TAPING PROTOCOL -->
        <section id="blueprint" style="background-color: var(--color-secondary); border-top: 1px solid var(--color-border); border-bottom: 1px solid var(--color-border);">
            <div class="section-title reveal-item" style="text-align: center;">
                <h2>THE 20,000MM HYDROSTATIC BLUEPRINT</h2>
                <p>Inspecting micro-seam sealing tape, YKK AquaGuard zipping, and 3-layer GORE-TEX membranes.</p>
            </div>
            
            <div class="luxury-card manifesto-box reveal-item" style="max-width: 980px; margin: 0 auto; padding: 4rem 3.5rem;">
                <div style="display: flex; gap: 3.5rem; align-items: center; flex-wrap: wrap;">
                    <div style="flex: 1; min-width: 300px; height: 380px; border-radius: 18px; overflow: hidden; border: 1px solid var(--color-border);">
                        <img src="img/craft.jpg" alt="Heat sealed seam taping machine applying waterproof tape on technical jacket" style="width: 100%; height: 100%; object-fit: cover;">
                    </div>
                    <div style="flex: 1.3; min-width: 300px;">
                        <span class="hero-badge">TECHNICAL BLUEPRINT</span>
                        <h3 style="font-size: 2rem; margin-top: 0.5rem; margin-bottom: 1.2rem;">The Heat-Sealed Micro Seam Protocol</h3>
                        <p style="color: var(--color-fg-muted); font-size: 1.05rem; line-height: 1.9; margin-bottom: 1.5rem;">"Mass-market jackets use standard needle stitching that leaves thousands of micro-punctures for rain to seep through. At Bold Outerwear Studio, every internal seam is heat-sealed with 13mm polyurethane seam-tape under high pressure, guaranteeing 100% waterproof integrity under 20,000mm hydrostatic pressure."</p>
                        <p style="color: var(--color-accent); font-weight: 700; font-family: var(--font-heading); font-size: 0.9rem; letter-spacing: 1.5px;">&mdash; CHIEF TECHNICAL ENGINEER &bull; OUTERWEAR GAZETTE</p>
                    </div>
                </div>
            </div>
        </section>

        <!-- SECTION 5: CURATED OUTERWEAR VAULT SHOWCASE GRID -->
        <section id="outerwear-catalog">
            <div class="section-title reveal-item">
                <h2>THE OUTERWEAR TACTICAL VAULT</h2>
                <p>Acquire certified storm-proof outerwear built in numbered limited production runs.</p>
            </div>
            
            <div class="product-grid">
                
                <!-- Jacket 1 -->
                <div class="luxury-card jacket-card reveal-item" data-category="parka">
                    <div class="product-img-wrapper">
                        <span class="category-tag">ARCTIC PARKA</span>
                        <span class="price-badge">$950</span>
                        <img src="img/jacket1.jpg" alt="Heavyweight storm proof arctic expedition parka" loading="lazy">
                    </div>
                    <div class="rating-stars">★★★★★ &bull; (185 Explorer Reviews)</div>
                    <h3>The Apex Polar Expedition Parka</h3>
                    <p class="blog-excerpt">Heavyweight arctic parka with 800 fill goose down insulation, storm hood, and 20,000mm waterproof shell.</p>
                    <div class="product-footer">
                        <span style="font-size: 0.85rem; color: var(--color-accent); font-weight: 600;">Rating: Sub-Zero -40°C</span>
                        <a href="collections.html" class="btn btn-primary" style="padding: 0.6rem 1.2rem; font-size: 0.75rem;">Acquire Piece</a>
                    </div>
                </div>

                <!-- Jacket 2 -->
                <div class="luxury-card jacket-card reveal-item" data-category="puffer">
                    <div class="product-img-wrapper">
                        <span class="category-tag">MODULAR PUFFER</span>
                        <span class="price-badge">$480</span>
                        <img src="img/jacket2.jpg" alt="Tactical modular down puffer jacket" loading="lazy">
                    </div>
                    <div class="rating-stars">★★★★★ &bull; (210 Explorer Reviews)</div>
                    <h3>The Stealth Modular Down Puffer</h3>
                    <p class="blog-excerpt">High-density ripstop nylon down jacket with detachable storm hood and internal carry sling harness.</p>
                    <div class="product-footer">
                        <span style="font-size: 0.85rem; color: var(--color-accent); font-weight: 600;">Fill: 800 Fill Down</span>
                        <a href="collections.html" class="btn btn-primary" style="padding: 0.6rem 1.2rem; font-size: 0.75rem;">Acquire Piece</a>
                    </div>
                </div>

                <!-- Jacket 3 -->
                <div class="luxury-card jacket-card reveal-item" data-category="hardshell">
                    <div class="product-img-wrapper">
                        <span class="category-tag">GORE-TEX SHELL</span>
                        <span class="price-badge">$380</span>
                        <img src="img/jacket3.jpg" alt="3-layer GORE-TEX hardshell weatherproof jacket" loading="lazy">
                    </div>
                    <div class="rating-stars">★★★★★ &bull; (160 Explorer Reviews)</div>
                    <h3>The Cyber-Shield GORE-TEX Hardshell</h3>
                    <p class="blog-excerpt">3-layer breathable hardshell featuring YKK AquaGuard zips, pit zip ventilation, and helmet-compatible hood.</p>
                    <div class="product-footer">
                        <span style="font-size: 0.85rem; color: var(--color-accent); font-weight: 600;">Membrane: 3-Layer GORE-TEX</span>
                        <a href="collections.html" class="btn btn-primary" style="padding: 0.6rem 1.2rem; font-size: 0.75rem;">Acquire Piece</a>
                    </div>
                </div>

            </div>
            
            <div style="text-align: center; margin-top: 4rem;" class="reveal-item">
                <a href="collections.html" class="btn btn-secondary">Explore Complete Outerwear Catalog</a>
            </div>
        </section>

        <!-- SECTION 6: OUTERWEAR PERFORMANCE SPECIFICATION AUDIT MATRIX TABLE -->
        <section class="comparison-section">
            <div class="section-title reveal-item">
                <h2>OUTERWEAR PERFORMANCE SPECIFICATION AUDIT MATRIX</h2>
                <p>Compare Bold Outerwear Studio technical standards against commercial fast-fashion jackets.</p>
            </div>
            
            <div class="luxury-card reveal-item" style="padding: 2.5rem; overflow-x: auto; border-radius: 20px;">
                <table style="width: 100%; border-collapse: collapse; text-align: left; min-width: 600px;">
                    <thead>
                        <tr style="border-bottom: 2px solid var(--color-border); font-weight: 600;">
                            <th style="padding: 1rem; font-family: var(--font-heading); font-size: 1.3rem;">Performance Metric</th>
                            <th style="padding: 1rem; color: var(--color-accent); font-family: var(--font-heading); font-size: 1.3rem;">Bold Outerwear Studio</th>
                            <th style="padding: 1rem; color: var(--color-fg-muted); font-family: var(--font-heading); font-size: 1.3rem;">Commercial Fast-Fashion Jackets</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr style="border-bottom: 1px solid var(--color-border);">
                            <td style="padding: 1rem; font-weight: 600;">Hydrostatic Head Waterproofing</td>
                            <td style="padding: 1rem; color: var(--color-accent);">20,000mm Extreme Hurricane-Proof Shield</td>
                            <td style="padding: 1rem; color: var(--color-fg-muted);">Uncertified basic DWR spray (soaks through in 10 mins)</td>
                        </tr>
                        <tr style="border-bottom: 1px solid var(--color-border);">
                            <td style="padding: 1rem; font-weight: 600;">Seam Construction & Sealing</td>
                            <td style="padding: 1rem; color: var(--color-accent);">100% Heat-Sealed Micro Polyurethane Seam Tape</td>
                            <td style="padding: 1rem; color: var(--color-fg-muted);">Unsealed needle punctures that leak under pressure</td>
                        </tr>
                        <tr style="border-bottom: 1px solid var(--color-border);">
                            <td style="padding: 1rem; font-weight: 600;">Down Thermal Loft Rating</td>
                            <td style="padding: 1rem; color: var(--color-accent);">800 Fill-Power RDS Certified Goose Down</td>
                            <td style="padding: 1rem; color: var(--color-fg-muted);">Low-grade synthetic polyester fiberfill (heavy & cold)</td>
                        </tr>
                        <tr style="border-bottom: 1px solid var(--color-border);">
                            <td style="padding: 1rem; font-weight: 600;">Zipper Hardware Protection</td>
                            <td style="padding: 1rem; color: var(--color-accent);">YKK AquaGuard Laminated Waterproof Zippers</td>
                            <td style="padding: 1rem; color: var(--color-fg-muted);">Standard open metal/nylon coil zippers</td>
                        </tr>
                        <tr>
                            <td style="padding: 1rem; font-weight: 600;">Fabric Abrasion Resistance</td>
                            <td style="padding: 1rem; color: var(--color-accent);">500D Cordura & High-Tenacity Ripstop Nylon</td>
                            <td style="padding: 1rem; color: var(--color-fg-muted);">Thin 50D polyester prone to tearing on branches</td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </section>

        <!-- SECTION 7: EXPEDITION REVIEWS & TESTIMONIALS -->
        <section id="testimonials">
            <div class="section-title reveal-item">
                <h2>EXPEDITION REVIEWS</h2>
                <p>Read testimonials from alpine mountaineers, techwear stylists, and extreme weather explorers.</p>
            </div>
            
            <div class="testimonials-grid">
                
                <!-- Review 1 -->
                <div class="luxury-card testimonial-card reveal-item">
                    <div class="quote-icon">“</div>
                    <div class="rating-stars">★★★★★</div>
                    <p style="color: var(--color-fg-muted); font-size: 1rem; line-height: 1.8;">"Wore the Apex Polar Expedition Parka during a Patagonian blizzard. Kept me completely warm and dry at -30°C. Phenomenal build."</p>
                    <div class="guest-profile">
                        <div class="guest-avatar">MK</div>
                        <div>
                            <strong style="color: var(--color-fg); display: block;">Markus K.</strong>
                            <span style="font-size: 0.8rem; color: var(--color-accent);">Alpine Explorer &bull; Oslo</span>
                        </div>
                    </div>
                </div>

                <!-- Review 2 -->
                <div class="luxury-card testimonial-card reveal-item">
                    <div class="quote-icon">“</div>
                    <div class="rating-stars">★★★★★</div>
                    <p style="color: var(--color-fg-muted); font-size: 1rem; line-height: 1.8;">"The Cyber-Shield GORE-TEX Hardshell's YKK AquaGuard zips and pit vents make it my daily choice for rainy Tokyo urban commuting."</p>
                    <div class="guest-profile">
                        <div class="guest-avatar">TN</div>
                        <div>
                            <strong style="color: var(--color-fg); display: block;">Takuya N.</strong>
                            <span style="font-size: 0.8rem; color: var(--color-accent);">Techwear Stylist &bull; Tokyo</span>
                        </div>
                    </div>
                </div>

                <!-- Review 3 -->
                <div class="luxury-card testimonial-card reveal-item">
                    <div class="quote-icon">“</div>
                    <div class="rating-stars">★★★★★</div>
                    <p style="color: var(--color-fg-muted); font-size: 1rem; line-height: 1.8;">"The 800 fill down loft in the Stealth Modular Puffer is unbelievably warm while compressing down tiny for backpack storage."</p>
                    <div class="guest-profile">
                        <div class="guest-avatar">AR</div>
                        <div>
                            <strong style="color: var(--color-fg); display: block;">Alex R.</strong>
                            <span style="font-size: 0.8rem; color: var(--color-accent);">Backcountry Guide &bull; Vancouver</span>
                        </div>
                    </div>
                </div>

            </div>
        </section>

        <!-- SECTION 8: INTERACTIVE ACCORDION FAQ -->
        <section id="faq" style="background-color: var(--color-secondary); border-top: 1px solid var(--color-border); border-bottom: 1px solid var(--color-border);">
            <div class="section-title reveal-item" style="text-align: center;">
                <h2>FREQUENTLY ASKED QUESTIONS</h2>
                <p>Everything you need to know about hydrostatic ratings, DWR care, and global expedition shipping.</p>
            </div>
            
            <div class="faq-container reveal-item">
                
                <!-- FAQ 1 -->
                <div class="faq-item active">
                    <div class="faq-question">
                        <h3>What does a 20,000mm Hydrostatic Head rating mean?</h3>
                        <span class="faq-icon">+</span>
                    </div>
                    <div class="faq-answer">
                        <p>A 20,000mm rating means a 20-meter column of water can rest on the fabric before a single drop seeps through. This represents hurricane-grade waterproof protection.</p>
                    </div>
                </div>

                <!-- FAQ 2 -->
                <div class="faq-item">
                    <div class="faq-question">
                        <h3>How should I clean and re-proof my technical hardshell jacket?</h3>
                        <span class="faq-icon">+</span>
                    </div>
                    <div class="faq-answer">
                        <p>Machine wash with technical outerwear cleaner (like Granger's or Nikwax) on warm gentle cycle, then tumble dry low to reactivate the DWR (Durable Water Repellent) surface coating.</p>
                    </div>
                </div>

                <!-- FAQ 3 -->
                <div class="faq-item">
                    <div class="faq-question">
                        <h3>What makes 800 Fill-Power Goose Down superior?</h3>
                        <span class="faq-icon">+</span>
                    </div>
                    <div class="faq-answer">
                        <p>Fill power measures warmth-to-weight ratio. 800 fill down traps massive volumes of insulating air per ounce, keeping you warm without heavy weight.</p>
                    </div>
                </div>

                <!-- FAQ 4 -->
                <div class="faq-item">
                    <div class="faq-question">
                        <h3>Are YKK AquaGuard zippers completely waterproof?</h3>
                        <span class="faq-icon">+</span>
                    </div>
                    <div class="faq-answer">
                        <p>Yes! YKK AquaGuard zippers feature polyurethane-laminated tape that seals out driving rain and wind without needing heavy storm flaps.</p>
                    </div>
                </div>

            </div>
        </section>

        <!-- REGISTRY NEWSLETTER & FOOTER -->
        <section class="newsletter-section reveal-item">
            <div class="luxury-card newsletter-box">
                <h2>THE OUTERWEAR EXPEDITION CLUB</h2>
                <p>Subscribe to our technical outerwear registry. Receive private invitations to limited vault drops, gear testing opportunities, and technical care guides.</p>
                <form class="newsletter-form" onsubmit="event.preventDefault(); alert('Thank you for joining the Outerwear Expedition Club!');">
                    <input type="email" class="newsletter-input" placeholder="Enter your email address" required aria-label="Email address">
                    <button type="submit" class="btn btn-primary">Subscribe</button>
                </form>
            </div>
        </section>

        <!-- Recent Gazette Articles -->
        <section class="recent-blogs">
            <div class="section-title reveal-item">
                <h2>FROM THE OUTERWEAR GAZETTE</h2>
                <p>Expert articles on hydrostatic testing, 800 fill goose down, and heat-sealed micro-seam taping.</p>
            </div>
            
            <div class="blog-grid">
                <!-- Blog 1 -->
                <div class="luxury-card reveal-item">
                    <div class="feature-img-wrapper">
                        <img src="img/journal1.jpg" alt="Understanding hydrostatic head waterproof ratings" loading="lazy">
                    </div>
                    <div class="feature-content">
                        <span class="blog-tag">Weather Science</span>
                        <h3>Hydrostatic Head Rating Guide</h3>
                        <p class="blog-excerpt">Understanding 20,000mm storm-proof testing and fabric water column pressure.</p>
                        <a href="blog/hydrostatic-head-rating-guide.html" class="blog-link">Read Article &rarr;</a>
                    </div>
                </div>

                <!-- Blog 2 -->
                <div class="luxury-card reveal-item">
                    <div class="feature-img-wrapper">
                        <img src="img/craft.jpg" alt="Heat-sealed micro seam taping for 100% waterproofing" loading="lazy">
                    </div>
                    <div class="feature-content">
                        <span class="blog-tag">Technical Craft</span>
                        <h3>Heat-Sealed Micro Seam Taping</h3>
                        <p class="blog-excerpt">How 13mm polyurethane seam tape eliminates needle puncture water leaks.</p>
                        <a href="blog/heat-sealed-seam-taping-tech.html" class="blog-link">Read Article &rarr;</a>
                    </div>
                </div>

                <!-- Blog 3 -->
                <div class="luxury-card reveal-item">
                    <div class="feature-img-wrapper">
                        <img src="img/journal2.jpg" alt="Goose down fill power 800 Fill vs synthetic insulation" loading="lazy">
                    </div>
                    <div class="feature-content">
                        <span class="blog-tag">Thermal Loft</span>
                        <h3>800 Fill-Power Goose Down Secrets</h3>
                        <p class="blog-excerpt">Comparing 800 fill down warmth-to-weight ratio against synthetic insulation.</p>
                        <a href="blog/800-fill-goose-down-insulation.html" class="blog-link">Read Article &rarr;</a>
                    </div>
                </div>
            </div>
        </section>

    </main>

    <!-- Footer -->
    <footer>
        <div class="footer-container">
            <div class="footer-col" style="flex: 1.5;">
                <a href="index.php" class="logo" style="margin-bottom: 2rem; display: inline-block;">Bold<span>Outerwear</span></a>
                <p>Bold Outerwear Studio produces technical weatherwear, storm-proof 20,000mm parkas, 800 fill goose down puffers, and 3-layer GORE-TEX hardshells.</p>
            </div>
            <div class="footer-col">
                <h4>Vault Navigation</h4>
                <ul>
                    <li><a href="index.php">Home</a></li>
                    <li><a href="collections.html">Collections</a></li>
                    <li><a href="blog/index.html">Blogs / Gazette</a></li>
                </ul>
            </div>
            <div class="footer-col">
                <h4>Compliance</h4>
                <ul>
                    <li><a href="privacy-policy.html">Privacy Policy</a></li>
                    <li><a href="terms.html">Terms & Conditions</a></li>
                    <li><a href="disclaimer.html">Disclaimer</a></li>
                    <li><a href="cookies.html">Cookies Policy</a></li>
                </ul>
            </div>
            <div class="footer-col" style="flex: 1.2;">
                <h4>Studio Headquarters</h4>
                <p><strong>Address:</strong><br>181 Mercer Street, New York, NY 10012, United States</p>
                <p><strong>Phone:</strong><br>+1-888-777-5845</p>
                <p><strong>Email:</strong><br>concierge@boldouterwearstudio.com</p>
            </div>
        </div>
        <div class="footer-bottom">
            <p>&copy; 2026 Bold Outerwear Studio. All rights reserved.</p>
            <div class="footer-bottom-links">
                <a href="privacy-policy.html">Privacy Policy</a>
                <a href="terms.html">Terms</a>
                <a href="cookies.html">Cookies</a>
            </div>
        </div>
    </footer>

    <!-- Cookie Consent Popup Banner -->
    <div class="cookie-banner" id="cookieConsentBanner">
        <h4 class="cookie-title">We Value Your Privacy</h4>
        <p class="cookie-text">We use cookies to analyze website traffic metrics, verify checkout security, and deliver personalized outerwear recommendations. By clicking "Accept All", you agree to our policies.</p>
        <div class="cookie-btns">
            <button class="btn btn-primary" id="acceptCookiesBtn">Accept All</button>
            <button class="btn btn-secondary" id="rejectCookiesBtn">Reject</button>
        </div>
    </div>

    <!-- JS Scripts -->
    <script src="script.js"></script>
</body>
</html>
