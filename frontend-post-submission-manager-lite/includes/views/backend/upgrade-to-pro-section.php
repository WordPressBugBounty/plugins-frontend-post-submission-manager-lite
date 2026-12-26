<?php defined('ABSPATH') || exit; ?>
<div class="fpsml-upgrade-page-wrap">
    <div class="fpsml-hero-section">
        <div class="fpsml-hero-left">
            <h4 class="fpsml-hero-left-h4">Frontend Post Submission Manager <span>PRO</span> </h4>
            <h1 class="fpsml-hero-heading">Unlock Advanced Frontend Post Submission for WordPress</h1>
            <ul class="fpsml-hero-feat">
                <li><img class="fpsml-hero-list-icon" src="<?php echo esc_url(FPSML_URL . '/assets/images/tick.svg'); ?>" />
                    Create Unlimited Submission Forms</li>
                <li><img class="fpsml-hero-list-icon" src="<?php echo esc_url(FPSML_URL . '/assets/images/tick.svg'); ?>" />
                    Let Users Manage Posts from the Frontend</li>
                <li><img class="fpsml-hero-list-icon" src="<?php echo esc_url(FPSML_URL . '/assets/images/tick.svg'); ?>" />
                    Add Advanced Fields, File Uploads & WYSIWYG Editor</li>
                <li><img class="fpsml-hero-list-icon" src="<?php echo esc_url(FPSML_URL . '/assets/images/tick.svg'); ?>" />
                    Accept Custom Post Types, Categories & Taxonomies</li>
            </ul>
            <div class="fpsml-hero-btn">
                <a class="fpsml-pri" href="<?php echo esc_url($this->upgrade_url($placement . '_hero')); ?>" target="_blank">
                    <span class="dashicons dashicons-cart"></span>
                    <input type="button" class="fpsml-hero-button-primary"
                        value="<?php esc_html_e('Upgrade to PRO - $25 Lifetime Updates', 'frontend-post-submission-manager-lite'); ?>">
                </a>
                <a href="<?php echo esc_url($this->demo_url($placement . '_hero')); ?>" target="_blank" class="fpsm-secondary"><input
                        type="button" class="fpsml-button-secondary"
                        value="<?php esc_html_e('View Demo', 'frontend-post-submission-manager-lite'); ?>"></a>
            </div>
        </div>

        <div class="fpsml-hero-right">
            <div class="fpsml-hero-img-wrap">
                <img class="fpsml-hero-list-icon fpsml-hero-img"
                    src="<?php echo esc_url(FPSML_URL . '/assets/images/fpsm-upgrade-hero.png'); ?>" />
            </div>
        </div>
    </div>
    <div class="fpsml-check-demo-section">
        <h2 class="fpsml-title">Trusted by Thousands of WordPress Users</h2>
        <div class="fpsml-trust-card-wrap">
            <div class="fpsml-trust-card">
                <div class="fpsml-trust-num">3.2K+</div>
                <div class="fpsml-trust-txt">ACTIVE INSTALLATIONS</div>
            </div>
            <div class="fpsml-trust-card">
                <div class="fpsml-trust-num">30+</div>
                <div class="fpsml-trust-txt">Ready-Made Templates</div>
            </div>
            <div class="fpsml-trust-card">
                <div class="fpsml-trust-num">4.9<img src="<?php echo esc_url(FPSML_URL . '/assets/images/stars.svg'); ?>" /></div>
                <div class="fpsml-trust-txt">Average Rating</div>
            </div>
        </div>
    </div>
        
    <div class="fpsml-check-demo-section">
        <h2 class="fpsml-title">Check our Demos</h2>
        <div class="fpsml-demo-card-wrap">
            <div class="fpsml-demo-card">
                <a href="<?php echo esc_url($this->demo_url($placement . '_guest', 'guest-post-form/')); ?>">
                    <div class="fpsm-demo-icon-wrap">
                        <img loading="lazy" src="<?php echo esc_url(FPSML_URL . '/assets/images/setting.svg'); ?>" />
                    </div>
                    <div>
                        <h5><?php esc_html_e('Submit a Guest Post', 'frontend-post-submission-manager-lite'); ?></h5>
                        <p><?php esc_html_e('No sign-in required', 'frontend-post-submission-manager-lite'); ?></p>
                    </div>

                </a>
            </div>
            <div class="fpsml-demo-card crd-2">
                <a href="<?php echo esc_url($this->demo_url($placement . '_admin', 'wp-admin/')); ?>">
                    <div class="fpsm-demo-icon-wrap">
                        <img loading="lazy" src="<?php echo esc_url(FPSML_URL . '/assets/images/backend.svg'); ?>" />
                    </div>
                    <div>
                        <h5>Backend Demo</h5>
                        <p>Admin Demo</p>
                    </div>

                </a>
            </div>
            <div class="fpsml-demo-card crd-3">
                <a href="<?php echo esc_url($this->demo_url($placement . '_dashboard', 'frontend-dashboard/')); ?>">
                    <div class="fpsm-demo-icon-wrap">
                        <img loading="lazy" src="<?php echo esc_url(FPSML_URL . '/assets/images/frontend.svg'); ?>" />
                    </div>
                    <div>
                        <h5><?php esc_html_e('Member Dashboard', 'frontend-post-submission-manager-lite'); ?></h5>
                        <p><?php esc_html_e('Sign-in required', 'frontend-post-submission-manager-lite'); ?></p>
                    </div>

                </a>
            </div>
            <div class="fpsml-demo-card crd-4">
                <a href="<?php echo esc_url($this->demo_url($placement . '_templates', 'templates-demo/')); ?>">
                    <div class="fpsm-demo-icon-wrap">
                        <img loading="lazy" src="<?php echo esc_url(FPSML_URL . '/assets/images/templates.svg'); ?>" />
                    </div>
                    <div>
                        <h5>All Templates</h5>
                        <p>Templates Demo</p>
                    </div>

                </a>
            </div>
        </div>
    </div>

    <div class="fpsml-feature-sec-wrap">
        <h2 class="fpsml-title">Pro Features That Help You Gather More Content With Less Effort</h2>
        <div class="fpsml-feature-card-wrap">
            <div class="fpsml-feat-card">
                <div class="fpsml-feat-img-wrap">
                    <img loading="lazy" src="<?php echo esc_url(FPSML_URL . '/assets/images/drag-drop.png'); ?>" />
                </div>
                <div class="fpsml-feat-des">
                    <h6 class="fpsml-feat-title">Drag & Drop Form Builder</h6>
                    <p class="fpsml-feat-p">You can create as many forms as you require with individual restrictions and
                        configurations.</p>
                </div>
            </div>
            <div class="fpsml-feat-card">
                <div class="fpsml-feat-img-wrap">
                    <img loading="lazy" src="<?php echo esc_url(FPSML_URL . '/assets/images/template.png'); ?>" />
                </div>
                <div class="fpsml-feat-des">
                    <h6 class="fpsml-feat-title">30+ Ready-Made Form Templates</h6>
                    <p class="fpsml-feat-p">Choose from 30+ professionally designed form templates and customize them to
                        match your site.</p>
                </div>
            </div>
            <div class="fpsml-feat-card">
                <div class="fpsml-feat-img-wrap">
                    <img loading="lazy" src="<?php echo esc_url(FPSML_URL . '/assets/images/frontend-dash.png'); ?>" />
                </div>
                <div class="fpsml-feat-des">
                    <h6 class="fpsml-feat-title">Frontend Post Dashboard</h6>
                    <p class="fpsml-feat-p">Allow users to view, edit, and manage their submitted posts from the frontend
                        without accessing your WordPress admin dashboard.</p>
                </div>
            </div>
            <div class="fpsml-feat-card">
                <div class="fpsml-feat-img-wrap">
                    <img loading="lazy" src="<?php echo esc_url(FPSML_URL . '/assets/images/post-type.png'); ?>" />
                </div>
                <div class="fpsml-feat-des">
                    <h6 class="fpsml-feat-title"> Post Type Support</h6>
                    <p class="fpsml-feat-p">Accept submissions for WordPress posts, pages, products, events, listings, or
                        any registered custom post type.</p>
                </div>
            </div>
            <div class="fpsml-feat-card">
                <div class="fpsml-feat-img-wrap">
                    <img loading="lazy" src="<?php echo esc_url(FPSML_URL . '/assets/images/taxonomy.png'); ?>" />
                </div>
                <div class="fpsml-feat-des">
                    <h6 class="fpsml-feat-title">Taxonomy Support</h6>
                    <p class="fpsml-feat-p">Let users assign categories, tags, and custom taxonomies while submitting
                        content from the frontend.</p>
                </div>
            </div>
            <div class="fpsml-feat-card">
                <div class="fpsml-feat-img-wrap">
                    <img loading="lazy" src="<?php echo esc_url(FPSML_URL . '/assets/images/custom-field.png'); ?>" />
                </div>
                <div class="fpsml-feat-des">
                    <h6 class="fpsml-feat-title">Advanced Custom Fields</h6>
                    <p class="fpsml-feat-p">Add date pickers, file uploads, number and phone fields, YouTube embeds, hidden fields, and rich-text editors.</p>
                </div>
            </div>
        </div>
        <div class="fpsml-upgrade-demo">
            <a class="fpsml-pri" href="<?php echo esc_url($this->upgrade_url($placement . '_features')); ?>" target="_blank">
                    <span class="dashicons dashicons-cart"></span>
                    <input type="button" class="fpsml-hero-button-primary"
                        value="<?php esc_html_e('Upgrade to PRO - $25 Lifetime Updates', 'frontend-post-submission-manager-lite'); ?>">
                </a>
        </div>
    </div>
     <div class="fpsml-check-demo-section">
        <h2 class="fpsml-title">What Our Customers Say</h2>
        <div class="fpsml-rating-card-wrap">

            <div class="fpsml-rating-track">

        <!-- Review 1 -->
        <div class="fpsml-rating-card">
            <div class="fpsml-review-text">
                Super, thanks for your immediate response on questions and your great plugin.
            </div>
            <div class="fpsml-rating-star">
                        <img src="<?php echo esc_url(FPSML_URL . '/assets/images/star.svg'); ?>" />
                        <img src="<?php echo esc_url(FPSML_URL . '/assets/images/star.svg'); ?>" />
                        <img src="<?php echo esc_url(FPSML_URL . '/assets/images/star.svg'); ?>" />
                        <img src="<?php echo esc_url(FPSML_URL . '/assets/images/star.svg'); ?>" />
                        <img src="<?php echo esc_url(FPSML_URL . '/assets/images/star.svg'); ?>" />
                    </div>
            <div class="fpsml-rating-detail">
                <div class="fpsml-rating-left">
                    <div class="fpsml-rating-img fpsml-rev-1"></div>
                    <div class="fpsml-rating-des">
                        <div class="fpsml-review-name">Agrotecnika</div>
                        <div class="fpsml-review-subject">Customer Support</div>
                    </div>
                </div>
                <div class="fpsml-rating-right">
                    <!-- <div class="fpsml-rating-star">
                        <img src="<?php echo esc_url(FPSML_URL . '/assets/images/star.svg'); ?>" />
                        <img src="<?php echo esc_url(FPSML_URL . '/assets/images/star.svg'); ?>" />
                        <img src="<?php echo esc_url(FPSML_URL . '/assets/images/star.svg'); ?>" />
                        <img src="<?php echo esc_url(FPSML_URL . '/assets/images/star.svg'); ?>" />
                        <img src="<?php echo esc_url(FPSML_URL . '/assets/images/star.svg'); ?>" />
                    </div> -->
                </div>
            </div>
        </div>

        <!-- Review 2 -->
        <div class="fpsml-rating-card">
            <div class="fpsml-review-text">
                Supercool Plugin. I tested some others. This is by far the best! Thanks a lot for this!
            </div>
                    <div class="fpsml-rating-star">
                        <img src="<?php echo esc_url(FPSML_URL . '/assets/images/star.svg'); ?>" />
                        <img src="<?php echo esc_url(FPSML_URL . '/assets/images/star.svg'); ?>" />
                        <img src="<?php echo esc_url(FPSML_URL . '/assets/images/star.svg'); ?>" />
                        <img src="<?php echo esc_url(FPSML_URL . '/assets/images/star.svg'); ?>" />
                        <img src="<?php echo esc_url(FPSML_URL . '/assets/images/star.svg'); ?>" />
                    </div>
            <div class="fpsml-rating-detail">
                <div class="fpsml-rating-left">
                    <div class="fpsml-rating-img fpsml-rev-2"></div>
                    <div class="fpsml-rating-des">
                        <div class="fpsml-review-name">olive22</div>
                        <div class="fpsml-review-subject">Feature Availability</div>
                    </div>
                </div>
                <div class="fpsml-rating-right">

                </div>
            </div>
        </div>

        <!-- Review 3 -->
        <div class="fpsml-rating-card">
            <div class="fpsml-review-text">
                Very functional and user-friendly plugin with very solid support! What else can a WP user want...
            </div>
                    <div class="fpsml-rating-star">
                        <img src="<?php echo esc_url(FPSML_URL . '/assets/images/star.svg'); ?>" />
                        <img src="<?php echo esc_url(FPSML_URL . '/assets/images/star.svg'); ?>" />
                        <img src="<?php echo esc_url(FPSML_URL . '/assets/images/star.svg'); ?>" />
                        <img src="<?php echo esc_url(FPSML_URL . '/assets/images/star.svg'); ?>" />
                        <img src="<?php echo esc_url(FPSML_URL . '/assets/images/star.svg'); ?>" />
                    </div>
            <div class="fpsml-rating-detail">
                <div class="fpsml-rating-left">
                    <div class="fpsml-rating-img fpsml-rev-2"></div>
                    <div class="fpsml-rating-des">
                        <div class="fpsml-review-name">Mightypixl</div>
                        <div class="fpsml-review-subject">Customizability</div>
                    </div>
                </div>
                <div class="fpsml-rating-right">
                </div>
            </div>
        </div>

        <!-- Review 4 -->
        <div class="fpsml-rating-card">
            <div class="fpsml-review-text">
                Best plugin for frontend post submission ever and the support is very good.
            </div>
                    <div class="fpsml-rating-star">
                        <img src="<?php echo esc_url(FPSML_URL . '/assets/images/star.svg'); ?>" />
                        <img src="<?php echo esc_url(FPSML_URL . '/assets/images/star.svg'); ?>" />
                        <img src="<?php echo esc_url(FPSML_URL . '/assets/images/star.svg'); ?>" />
                        <img src="<?php echo esc_url(FPSML_URL . '/assets/images/star.svg'); ?>" />
                        <img src="<?php echo esc_url(FPSML_URL . '/assets/images/star.svg'); ?>" />
                    </div>
            <div class="fpsml-rating-detail">
                <div class="fpsml-rating-left">
                    <div class="fpsml-rating-img fpsml-rev-2"></div>
                    <div class="fpsml-rating-des">
                        <div class="fpsml-review-name">tondosusanto</div>
                        <div class="fpsml-review-subject">Customer Support</div>
                    </div>
                </div>
                <div class="fpsml-rating-right">
                </div>
            </div>
        </div>

        <!-- Review 5 -->
        <div class="fpsml-rating-card">
            <div class="fpsml-review-text">
                The support is great but I also love the features that this plugin gives for such a small price tag.
            </div>
                    <div class="fpsml-rating-star">
                        <img src="<?php echo esc_url(FPSML_URL . '/assets/images/star.svg'); ?>" />
                        <img src="<?php echo esc_url(FPSML_URL . '/assets/images/star.svg'); ?>" />
                        <img src="<?php echo esc_url(FPSML_URL . '/assets/images/star.svg'); ?>" />
                        <img src="<?php echo esc_url(FPSML_URL . '/assets/images/star.svg'); ?>" />
                        <img src="<?php echo esc_url(FPSML_URL . '/assets/images/star.svg'); ?>" />
                    </div>
            <div class="fpsml-rating-detail">
                <div class="fpsml-rating-left">
                    <div class="fpsml-rating-img fpsml-rev-2"></div>
                    <div class="fpsml-rating-des">
                        <div class="fpsml-review-name">stuffmartusa2</div>
                        <div class="fpsml-review-subject">Others</div>
                    </div>
                </div>
                <div class="fpsml-rating-right">
                </div>
            </div>
        </div>

    </div>

    <div class="fpsml-slider-nav">
        <button type="button" class="fpsml-prev">←</button>
        <button type="button" class="fpsml-next">→</button>
    </div>

</div>
    </div>
    <div class="wps-fpsm-faq-wrap">
        <div class="wps-fpsm-temp-sec-content wps-fpsm-second-heading">
            <h2 class="fpsml-title">Frequently Asked Questions</h2>
        </div>
        <section class="fpsml-faq-container">
            <div class="fpsml-faq-item">
                <button type="button" class="fpsml-faq-question">
                    What do I get when I upgrade to PRO?
                    <span class="fpsml-faq-icon">+</span>
                </button>
                <div class="fpsml-faq-answer">
                    You unlock unlimited submission forms, 30+ form templates, advanced custom fields, frontend user
                    dashboard, custom post type support, custom taxonomies, submission limits, layout customization, and
                    dedicated support.
                </div>
            </div>

            <div class="fpsml-faq-item">
                <button type="button" class="fpsml-faq-question">
                    Can I create unlimited submission forms?
                    <span class="fpsml-faq-icon">+</span>
                </button>
                <div class="fpsml-faq-answer">
                    Yes. PRO lets you create unlimited forms with separate fields, restrictions, layouts, and submission
                    settings for different use cases.
                </div>
            </div>

            <div class="fpsml-faq-item">
                <button type="button" class="fpsml-faq-question">
                    Can users manage their submitted posts from the frontend?
                    <span class="fpsml-faq-icon">+</span>
                </button>
                <div class="fpsml-faq-answer">
                    Yes. PRO includes a frontend dashboard where users can view, edit, and manage their submitted posts
                    without accessing your WordPress admin area.
                </div>
            </div>
            
            <div class="fpsml-faq-item">
                <button type="button" class="fpsml-faq-question">
                    Does PRO support custom post types?
                    <span class="fpsml-faq-icon">+</span>
                </button>
                <div class="fpsml-faq-answer">
                    Yes. You can accept submissions for posts, pages, products, events, listings, or any registered
                    custom post type.
                </div>
            </div>

            <div class="fpsml-faq-item">
                <button type="button" class="fpsml-faq-question">
                    Can I add advanced custom fields to my forms?
                    <span class="fpsml-faq-icon">+</span>
                </button>
                <div class="fpsml-faq-answer">
                    Yes. PRO adds number fields, date pickers, file uploads, phone fields, YouTube embeds, hidden fields, and rich-text editors.
                </div>
            </div>

            <div class="fpsml-faq-item">
                <button type="button" class="fpsml-faq-question">
                    Can users select categories, tags, or custom taxonomies while submitting?
                    <span class="fpsml-faq-icon">+</span>
                </button>
                <div class="fpsml-faq-answer">
                    Yes. PRO supports default WordPress taxonomies and registered custom taxonomies, so submitted
                    content can be organized properly from the frontend.
                </div>
            </div>

            <div class="fpsml-faq-item">
                <button type="button" class="fpsml-faq-question">
                    Can I control how many posts users can submit?
                    <span class="fpsml-faq-icon">+</span>
                </button>
                <div class="fpsml-faq-answer">
                    Yes. PRO includes post submission limits, useful for membership sites, directories, guest posting,
                    paid submissions, and controlled publishing workflows.
                </div>
            </div>

            <div class="fpsml-faq-item">
                <button type="button" class="fpsml-faq-question">
                    Is the $25 price a one-time payment?
                    <span class="fpsml-faq-icon">+</span>
                </button>
                <div class="fpsml-faq-answer">
                    Yes. Frontend Post Submission Manager PRO is available for $25 with lifetime updates.
                </div>
            </div>

        </section>
    </div>

    <div class="fpsml-how-it-work-section">
        <span class="fpsml-how-it-work-tag">HOW IT WORKS</span>
        <h2 class="fpsml-title">From Submission to Publication in 4 Simple Steps</h2>
        <div class="fpsml-hiw-card-wrap">
            <div class="fpsml-hiw-card fpsml-crd-1">
                <div class="fpsml-hiw-img-wrap">
                    <img loading="lazy" src="<?php echo esc_url(FPSML_URL . '/assets/images/create-submission.png'); ?>" />
                    <div class="fpsml-num">1</div>
                </div>
            <div class="fpsml-hiw-des">
                <div class="fpsml-hiw-icon-icon">
                 <img src="<?php echo esc_url(FPSML_URL . '/assets/images/create-form.svg'); ?>" />
             </div>
            <div class="fpsml-hiw-content">
                <h4>Create Submission Form</h4>
                <p>Empower users to contribute content while you stay in control.</p>
            </div>
                </div>
            </div>
                        <div class="fpsml-hiw-card fpsml-crd-2">
                <div class="fpsml-hiw-img-wrap">
                    <img loading="lazy" src="<?php echo esc_url(FPSML_URL . '/assets/images/form.png'); ?>" />
                    <div class="fpsml-num">2</div>
                </div>
            <div class="fpsml-hiw-des">
                <div class="fpsml-hiw-icon-icon">
                 <img src="<?php echo esc_url(FPSML_URL . '/assets/images/data.svg'); ?>" />
             </div>
            <div class="fpsml-hiw-content">
                <h4>Collect User Content</h4>
                <p>Allow users to submit posts, listings, events, and other content from the frontend.</p>
            </div>
                </div>
            </div>
                        <div class="fpsml-hiw-card fpsml-crd-3">
                <div class="fpsml-hiw-img-wrap">
                    <img loading="lazy" src="<?php echo esc_url(FPSML_URL . '/assets/images/review.png'); ?>" />
                    <div class="fpsml-num">3</div>
                </div>
            <div class="fpsml-hiw-des">
                <div class="fpsml-hiw-icon-icon">
                 <img src="<?php echo esc_url(FPSML_URL . '/assets/images/eye.svg'); ?>" />
             </div>
            <div class="fpsml-hiw-content">
                <h4>Review & Moderate</h4>
                <p>Approve, reject, or edit submissions before publishing them to your website.</p>
            </div>
                </div>
            </div>
                        <div class="fpsml-hiw-card fpsml-crd-4">
                <div class="fpsml-hiw-img-wrap">
                    <img loading="lazy" src="<?php echo esc_url(FPSML_URL . '/assets/images/publish.png'); ?>" />
                    <div class="fpsml-num">4</div>
                </div>
            <div class="fpsml-hiw-des">
                <div class="fpsml-hiw-icon-icon">
                 <img src="<?php echo esc_url(FPSML_URL . '/assets/images/rock.svg'); ?>" />
             </div>
            <div class="fpsml-hiw-content">
                <h4>Publish Instantly</h4>
                <p>Automatically or manually publish approved content to your WordPress site.</p>
            </div>
                </div>
            </div>
        </div>
    </div>
        <div class="fpsml-ad-section-wrap">
        <div class="fpsml-ad-left">
            <div class="fpsml-ad-icon">
                 <img src="<?php echo esc_url(FPSML_URL . '/assets/images/rocket.svg'); ?>" />
            </div>
            <div class="fpsml-ad-content">
                <h4>Build a Thriving Community With User-Generated Content</h4>
                <p>Empower users to contribute content while you stay in control.</p>
            </div>
        </div>
        <div class="fpsml-ad-right">
            <div class="fpsml-ad-btn">
                <a class="fpsml-pri" href="<?php echo esc_url($this->upgrade_url($placement . '_footer')); ?>" target="_blank">
                    <span class="dashicons dashicons-cart"></span>
                    <input type="button" class="fpsml-hero-button-primary"
                        value="<?php esc_html_e('Upgrade to PRO - $25 Lifetime Updates', 'frontend-post-submission-manager-lite'); ?>">
                </a>
                <a href="<?php echo esc_url($this->demo_url($placement . '_footer')); ?>" target="_blank" class="fpsm-secondary"><input
                        type="button" class="fpsml-button-secondary"
                        value="<?php esc_html_e('View Demo', 'frontend-post-submission-manager-lite'); ?>"></a>
            </div>
        </div>
    </div>




</div>










