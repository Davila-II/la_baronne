
                    <!-- content-->
                    <div class="content">
                        <!--fixed-column-wrap-->
                        <div class="fixed-column-wrap init_fx-column">
                            <!--fixed-column-wrap-content-->
                            <div class="fixed-column-wrap-content">
                                <div class="fixed-column-wrap_bg">
                                    <div class="bg" data-bg="images/bg/3.jpg"></div>
                                    <div class="overlay"></div>
                                    <div class="hero-scroll-down-notifer  ">
                                        <div class="scroll-down-wrap ">
                                            <div class="mousey">
                                                <div class="scroller"></div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="fixed-column-dec"></div>
                                </div>
                                <!--fixed-column-wrap_title-->
                                <div class="fixed-column-wrap_title">
                                    <h2><span><?= __("nav_about") ?></span></h2>
                                </div>
                                <!--fixed-column-wrap_title end-->
                                <div class="scroll-notifer"><?= __("scroll_down") ?></div>
                                <!-- arrow nav -->
                                <!-- arrow nav end-->
                                <div class="fwc-dec fwc-dec_top"></div>
                                <div class="fwc-dec fwc-dec_right"></div>
                                <div class="fixed-column-wrap_dec"></div>
                            </div>
                            <!--fixed-column-wrap-content end-->
                        </div>
                        <!--fixed-column-wrap end-->
                        <!--column-wrap--> 
                        <div class="column-wrap">
                            <!--column-wrap-container -->   
                            <div class="column-wrap-container white-bg fl-wrap single_cwc">
                                <div class="col-wc_dec"></div>
                                <!--section--> 
                                <section id="sec1" class="scroll-con-sec" style="padding-bottom: 10px;">
                                    <div class="container">
                                        <div class="section-title fl-wrap">
                                            <h2><?= __('sec_about_title') ?></h2>
                                            <p style="max-width:600px !important"><?= __('sec_about_text') ?></p>
                                            <div class="sec-title_dec"></div>
                                        </div>
                                        <div class="row">
                                            <div class="col-md-5">
                                                <div class="about-img fl-wrap">
                                                    <img src="images/about.jpg" class="respimg" alt="">
                                                </div>
                                            </div>
                                            <div class="col-md-7">
                                                <div class="text-block fl-wrap">
                                                    <h4 class="text-block_subtitle"><?= __('sec_about_subtitle') ?></h4>
                                                    <p><?= __('sec_about_p1') ?></p>
                                                    <p><?= __('sec_about_p2') ?></p>
                                                    <p><?= __('sec_about_p3') ?></p>
                                                    <p><?= __('sec_about_p4') ?></p>
                                                    
                                                    <a href="#sec2" class="btn float-btn custom-scroll-link"><?= i18n::isEn() ? 'Our Values' : 'Nos valeurs' ?></a>
                                                </div>
                                            </div>
                                        </div>
                                       
                                        <?php /* Compteurs temporairement masqués en attendant les données vérifiées du client */ ?>
                                    </div>
                                    <div class="section-number">
                                        <span>0</span>1<strong>.</strong>
                                    </div>
                                </section>
                                <!--section end--> 
                                 <section id="sec2" class="scroll-con-sec" style="padding-top: 10px;">
                                    <div class="container">
                                        <div class="text-block fl-wrap" style="padding-left: 0px;">
                                            <?php if (i18n::isEn()): ?>
                                                <h4 class="text-block_subtitle">Our Values</h4>
                                                <p>To ensure the sustainable growth of our firm and the fulfillment of our team, we uphold the following values:</p>
                                                <p><b>RESPECT, DISCIPLINE &amp; TRUST</b><br>Respecting each other, staying disciplined, and building trust: the foundation of every human relationship to work effectively in peace of mind.</p>
                                                <p><b>AUTONOMY &amp; RESPONSIBILITY</b><br>Working independently and responsibly to deliver every assignment entrusted to us.</p>
                                                <p><b>ADAPTABILITY &amp; INNOVATION</b><br>Continuously adapting to build lasting performance and innovating (scanners, drones, modern surveying tools) to meet client expectations.</p>
                                                <p><b>EXPERTISE</b><br>Ensuring our clients’ security through service quality and professionalism.</p>
                                                <p><b>COLLABORATION</b><br>Working together to understand client needs and progress collectively.</p>
                                                <p><b>SAFETY, HEALTH &amp; ENVIRONMENT</b><br>Protecting the safety and health of our teams while respecting the environment.</p>
                                            <?php else: ?>
                                                <h4 class="text-block_subtitle">Nos valeurs</h4>
                                                <p>Pour garantir le développement économique de notre structure et l’épanouissement de nos collaborateurs, nous défendons les valeurs suivantes :</p>
                                                <p><b>RESPECT, DISCIPLINE &amp; CONFIANCE</b><br>Se respecter, être discipliné, se faire confiance : socle fondateur de toute relation humaine, pour travailler efficacement dans la sérénité.</p>
                                                <p><b>AUTONOMIE &amp; RESPONSABILITÉ</b><br>Travailler en toute autonomie pour réaliser les missions et tâches confiées.</p>
                                                <p><b>ADAPTABILITÉ &amp; INNOVATION</b><br>S’adapter en permanence pour construire une performance durable. Innover constamment pour relever les défis technologiques (utilisation de scanner, drones…) et répondre aux attentes de nos clients.</p>
                                                <p><b>EXPERTISE</b><br>Garantir la sécurité de nos clients grâce à la qualité de nos prestations et à notre professionnalisme. Proposer notre expertise, notamment dans le domaine des réseaux.</p>
                                                <p><b>COLLABORATION</b><br>Collaborer pour s’ouvrir aux autres, mieux comprendre leurs attentes et découvrir de nouveaux champs d’activités. Travailler ensemble pour progresser.</p>
                                                <p><b>SÉCURITÉ, SANTÉ, ENVIRONNEMENT</b><br>Garantir la sécurité et la santé de nos collaborateurs et respecter l’environnement sont nos priorités.</p>
                                            <?php endif; ?>
                                        </div>
                                                </div>
                                           </section>
                            </div>
                            


                            <!--column-wrap-container end-->  
                           
                        </div>
                        <!--column-wrap end-->					
                        <div class="limit-box fl-wrap"></div>
                    </div>
                    <!-- content end  -->
                  