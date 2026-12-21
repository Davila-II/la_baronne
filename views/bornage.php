
<?php $isEn = i18n::isEn(); $serviceLabel = $isEn ? 'Land Demarcation Department' : 'Service Bornage & Délimitation'; ?>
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
                                    <h2><span><?= __('nav_services') ?></span></h2>
                                </div>
                                <!--fixed-column-wrap_title end-->
                                <div class="scroll-notifer"><?= __('scroll_down') ?></div>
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
                                <section id="sec1" class="scroll-con-sec">
                                    <div class="container">
                                        <div class="section-title fl-wrap">
                                            <h2><?= __('nav_bornage') ?></h2>
                                                                                        <div class="sec-title_dec"></div>
                                        </div>
                                        <div class="column-wrap-media fl-wrap">
                                            <img src="images/services/6.jpg"  class="respimg" alt="">
                                        </div>
                                        <div class="pr-details-wrap pr-det_vis fl-wrap">
                                            <div class="row">
                                                
                                                <div class="col-md-12">
                                                      <p><?= $isEn
                                                          ? 'Land demarcation is one of the core services offered by DjoKhouse SARL. Our experienced team handles amicable demarcation so you know the exact surface area and boundaries of your property while preventing neighborhood disputes. We intervene in particular:'
                                                          : 'Le bornage de terrain fait partie des prestations proposées par le bureau d’étude DjoKhouse SARL. Sollicitez nos services pour un bornage à l’amiable afin de connaître exactement la surface et les limites de votre propriété tout en prévenant les litiges de voisinage. Nous intervenons notamment :' ?></p>
                                                        <ul>
                                                            <?php if ($isEn): ?>
                                                                <li style="text-align:left">Before construction work, especially when the plot comes from a subdivision</li>
                                                                <li style="text-align:left">Before building a perimeter fence</li>
                                                                <li style="text-align:left">Before planting trees or landscaping near property boundaries</li>
                                                                <li style="text-align:left">Following the division of a built plot</li>
                                                                <li style="text-align:left">For complete administrative processing of demarcation files</li>
                                                            <?php else: ?>
                                                                <li style="text-align:left">Avant des travaux de construction, surtout si le terrain est issu d’un lotissement</li>
                                                                <li style="text-align:left">Avant l’édification d’une clôture</li>
                                                                <li style="text-align:left">Avant la plantation d’arbres ou l’aménagement près des limites de la propriété</li>
                                                                <li style="text-align:left">Suite à la division d’un terrain bâti</li>
                                                                <li style="text-align:left">Pour le traitement complet des dossiers de bornage</li>
                                                            <?php endif; ?>
                                                        </ul>
                                                        <?php include(__DIR__ . '/partials/service_steps_contact.php'); ?>
                                                </div>
                                            </div>
                                            <div class="pr-subtitle no-top-mar" style="margin-top: 20px;"><?= $isEn ? 'Recent Projects &amp; Offers' : 'Quelques réalisations' ?></div>
                                        </div>
                                    </div>
                                    <div class="clearfix"></div>
                                    <!--grid-carousel-wrap -->
                                    <?php include(__DIR__ . '/partials/service_projects_carousel.php'); ?>
                                    <!--grid-carousel-wrap end -->							
                                    <div class="clearfix"></div>
                                    <div class="section-number">
                                        <span>0</span>2<strong>.</strong>
                                    </div>
                                </section>
                                <!--section end--> 
                            </div>
                            <!--column-wrap-container end-->  
                            <div class="scroll-fixed-column-content sn_wrap fl-wrap">
                                <div class="container">
                                    <!--page-scroll-nav-->
                                    <div class="services-nav">
                                        <ul>
                                            <li><a href="conseils">Conseils</a></li>
                                            <li><a href="urbanisme">Urbanisme</a></li>
                                            <li><a href="topographie">Topographie</a></li>
                                            <li><a href="bornage">Bornage</a></li>
                                            <li><a href="prestation">Prestation</a></li>
                                        </ul>
                                    </div>
                                    <!--page-scroll-nav end-->							
                                </div>
                            </div>
                        </div>
                        <!--column-wrap end-->					
                        <div class="limit-box fl-wrap"></div>
                    </div>
                    <!-- content end  -->
                  