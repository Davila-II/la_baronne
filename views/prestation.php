<?php $isEn = i18n::isEn(); $serviceLabel = $isEn ? 'Civil Works & Services Department' : 'Service Prestations & BTP'; ?>
                    <!-- content-->
                    <div class="content">
                        <!--fixed-column-wrap-->
                        <div class="fixed-column-wrap init_fx-column">
                            <!--fixed-column-wrap-content-->
                            <div class="fixed-column-wrap-content">
                                <div class="fixed-column-wrap_bg">
                                    <div class="bg" data-bg="images/bg/3.jpg"></div>
                                    <div class="overlay"></div>
                                    <div class="hero-scroll-down-notifer">
                                        <div class="scroll-down-wrap">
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
                                            <h2><?= __('nav_prestation') ?></h2>
                                            <div class="sec-title_dec"></div>
                                        </div>
                                        <div class="column-wrap-media fl-wrap">
                                            <img src="images/services/3.jpg" class="respimg" alt="">
                                        </div>
                                        <div class="pr-details-wrap pr-det_vis fl-wrap">
                                            <div class="row">
                                                <div class="col-md-12">
                                                    <p><?= $isEn
                                                        ? 'With its team of qualified professionals, DjoKhouse SARL responds effectively to requests from individuals, businesses, and public administrations across several areas:'
                                                        : 'Avec son équipe de professionnels qualifiés, DjoKhouse SARL répond favorablement aux demandes des particuliers, des entreprises et des administrations dans plusieurs domaines :' ?></p>
                                                    <ul>
                                                        <?php if ($isEn): ?>
                                                            <li style="text-align:left">Construction &amp; Civil Works (BTP)</li>
                                                            <li style="text-align:left">Interior design and decoration</li>
                                                            <li style="text-align:left">Site supervision of structural and finishing works</li>
                                                            <li style="text-align:left">Sourcing and coordination of vetted contractors</li>
                                                        <?php else: ?>
                                                            <li style="text-align:left">BTP et travaux de construction</li>
                                                            <li style="text-align:left">Design et décoration d’intérieur</li>
                                                            <li style="text-align:left">Suivi des gros et moyens œuvres</li>
                                                            <li style="text-align:left">Recherche et coordination de prestataires</li>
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
                                            <li><a href="conseils" class="ajax"><?= __('nav_conseils') ?></a></li>
                                            <li><a href="urbanisme" class="ajax"><?= __('nav_urbanisme') ?></a></li>
                                            <li><a href="topographie" class="ajax"><?= __('nav_topographie') ?></a></li>
                                            <li><a href="bornage" class="ajax"><?= __('nav_bornage') ?></a></li>
                                            <li><a href="prestation" class="ajax"><?= __('nav_prestation') ?></a></li>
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
