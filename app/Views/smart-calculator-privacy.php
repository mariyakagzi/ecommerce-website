<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>
<?php
$h = 'font-family: \'Urbanist\', sans-serif; color: #0F172A; font-size: 1.4rem;';
?>
<main class="main">
    <div class="page-header page-header-bg text-left" style="background: linear-gradient(135deg, #0F172A 0%, #1E293B 100%); padding: 65px 0; border-bottom: 4px solid #1D5EB8;">
        <div class="container">
            <h1 class="text-white font-weight-bold mb-2" style="font-family: 'Urbanist', sans-serif; font-size: 2.6rem; font-weight: 800;">Privacy Policy &ndash; Smart Calculator: Utilities</h1>
            <p class="font-weight-semibold mb-0" style="font-family: 'Albert Sans', sans-serif; font-size: 1.15rem; letter-spacing: 0.4px; color: #93C5FD !important;">Android app by Kagzi Ventures &bull; Package: com.mariya.smartcalc</p>
        </div>
    </div>

    <nav aria-label="breadcrumb" class="breadcrumb-nav mb-4" style="background: #F8FAFC; border-bottom: 1px solid #E2E8F0;">
        <div class="container">
            <ol class="breadcrumb py-3 mb-0" style="background: transparent;">
                <li class="breadcrumb-item"><a href="<?= base_url('/') ?>" style="color: #1D5EB8; font-weight: 600;"><i class="icon-home mr-1"></i> Home</a></li>
                <li class="breadcrumb-item"><a href="<?= base_url('app-development') ?>" style="color: #1D5EB8; font-weight: 600;">App Development</a></li>
                <li class="breadcrumb-item active text-dark font-weight-semibold" aria-current="page">Smart Calculator: Utilities Privacy Policy</li>
            </ol>
        </div>
    </nav>

    <div class="legal-page-section pb-5">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-lg-10">
                    <div class="card border-0 shadow-sm p-4 p-md-5" style="border-radius: 14px; border-top: 4px solid #1D5EB8 !important;">

                        <!-- App & developer identification -->
                        <div class="mb-4 p-3" style="background:#F8FAFC; border:1px solid #E2E8F0; border-radius:10px; font-size:0.98rem; line-height:1.8; color:#334155;">
                            <strong>Effective date:</strong> December 10, 2026<br>
                            <strong>App name:</strong> Smart Calculator: Utilities<br>
                            <strong>Package name:</strong> com.mariya.smartcalc<br>
                            <strong>Platform:</strong> Android (Google Play Store)<br>
                            <strong>Developer website:</strong> <a href="<?= base_url('/') ?>"><?= esc(rtrim(base_url(), '/')) ?></a>
                        </div>

                        <div style="font-family: 'Albert Sans', sans-serif; font-size: 1.05rem; line-height: 1.8; color: #334155;">

                            <p>
                                Thank you for using <strong>Smart Calculator: Utilities</strong> ("we", "our", or "the App").
                                Your privacy is important to us. This Privacy Policy explains how information is handled when you use our mobile application.
                            </p>

                            <h3 class="font-weight-bold mt-5 mb-3" style="<?= $h ?>">1. No Personal Data Collection &amp; Offline-First Storage</h3>
                            <ul class="pl-4">
                                <li><strong>No account required:</strong> The App does not require user registration, login, or account creation.</li>
                                <li><strong>No personal information collected by us:</strong> We do not collect, store, transmit, or sell personally identifiable information (such as your name, email address, phone number, contacts, photos, or precise location).</li>
                                <li><strong>Local device storage only:</strong> Your calculation history, favorite tools, theme preference, default currency, number formatting preference, and cached currency exchange rates are stored <strong>strictly locally on your device</strong> using Android's sandboxed Room SQLite database and DataStore preferences. This local data never leaves your device.</li>
                            </ul>

                            <h3 class="font-weight-bold mt-5 mb-3" style="<?= $h ?>">2. How the App Uses Internet Access</h3>
                            <p>The App works offline for all standard calculations. Internet access is used only for:</p>
                            <ul class="pl-4">
                                <li><strong>Currency exchange rates:</strong> When you refresh exchange rates in the Currency Converter, the App requests publicly available, non-personal exchange rate data. No personal user data is transmitted.</li>
                                <li><strong>Advertising (Google AdMob):</strong> The App displays banner advertisements served by Google AdMob.</li>
                            </ul>

                            <h3 class="font-weight-bold mt-5 mb-3" style="<?= $h ?>">3. Third-Party Services &amp; Advertising (Google AdMob)</h3>
                            <p>
                                We use <strong>Google AdMob</strong> (Google Play Services) to display banner advertisements. To serve, personalize, measure, and prevent fraud on ads, the Google Mobile Ads SDK may automatically collect and process certain device and usage data, including:
                            </p>
                            <ul class="pl-4">
                                <li>Advertising ID (<code>AD_ID</code>) and other device identifiers</li>
                                <li>IP address (used for general region/country-level ad delivery)</li>
                                <li>App interactions and basic diagnostics/crash performance telemetry</li>
                            </ul>
                            <p>This data is handled by Google in accordance with Google's Privacy Policy:</p>
                            <ul class="pl-4">
                                <li><a href="https://policies.google.com/privacy" target="_blank" rel="noopener noreferrer">Google Privacy Policy</a></li>
                                <li><a href="https://policies.google.com/technologies/partner-sites" target="_blank" rel="noopener noreferrer">How Google uses data from partner apps</a></li>
                                <li><a href="https://policies.google.com/technologies/ads" target="_blank" rel="noopener noreferrer">Google Advertising Technologies</a></li>
                            </ul>
                            <p>
                                You can opt out of personalized advertising or reset your Advertising ID at any time in your Android device settings
                                (<strong>Settings &rarr; Privacy &rarr; Ads</strong> or <strong>Settings &rarr; Google &rarr; Ads</strong>).
                            </p>

                            <h3 class="font-weight-bold mt-5 mb-3" style="<?= $h ?>">4. App Permissions</h3>
                            <p>The App requests only minimal permissions necessary to operate:</p>
                            <ul class="pl-4">
                                <li><code>android.permission.INTERNET</code>: Used to load AdMob banner ads and fetch public currency exchange rates.</li>
                                <li><code>android.permission.ACCESS_NETWORK_STATE</code>: Used to check whether an internet connection is available before requesting exchange rates or ads.</li>
                                <li><code>com.google.android.gms.permission.AD_ID</code>: Used by the Google Mobile Ads SDK for advertising delivery and measurement.</li>
                            </ul>
                            <p>The App does <strong>not</strong> access your camera, microphone, contacts, SMS, call logs, or external files.</p>

                            <h3 class="font-weight-bold mt-5 mb-3" style="<?= $h ?>">5. Data Retention &amp; Deletion</h3>
                            <p>Because we do not store personal data on our own servers, all calculation history and preferences remain solely on your device:</p>
                            <ul class="pl-4">
                                <li>You can clear saved calculation history anytime inside the App (<strong>Settings &rarr; Clear History</strong>).</li>
                                <li>Uninstalling the App permanently removes all locally stored App data from your device.</li>
                            </ul>

                            <h3 class="font-weight-bold mt-5 mb-3" style="<?= $h ?>">6. Children&rsquo;s Privacy</h3>
                            <p>
                                Smart Calculator: Utilities is a general-audience utility app and is <strong>not directed to children under the age of 13</strong>.
                                We do not knowingly collect personal information from children. If you believe a child has provided personal data through third-party ad interactions, please contact us so we can address it promptly.
                            </p>

                            <h3 class="font-weight-bold mt-5 mb-3" style="<?= $h ?>">7. Changes to This Privacy Policy</h3>
                            <p>
                                We may update this Privacy Policy from time to time. Any updates will be posted on this page with a revised effective date.
                            </p>

                            <h3 class="font-weight-bold mt-5 mb-3" style="<?= $h ?>">8. Contact Us</h3>
                            <p>If you have any questions or suggestions about this Privacy Policy or the App, please contact us at:</p>
                            <div class="p-3" style="background:#F1F5F9; border-radius:8px;">
                                <strong>Kagzi Ventures</strong><br>
                                822, Flat No. 7, Khatiwala Tank, Indore, Madhya Pradesh 452014, India<br>
                                Support email: <a href="mailto:info@kagziventures.in">info@kagziventures.in</a><br>
                                Phone / WhatsApp: <a href="tel:+919753875213">+91 97538 75213</a><br>
                                Developer website: <a href="<?= base_url('/') ?>"><?= esc(rtrim(base_url(), '/')) ?></a>
                            </div>

                            <p class="mt-4 mb-0">
                                Our general website privacy policy is available at
                                <a href="<?= base_url('privacy-policy') ?>"><?= esc(rtrim(base_url('privacy-policy'), '/')) ?></a>.
                            </p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</main>
<?= $this->endSection() ?>
