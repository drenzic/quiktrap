<?php
/**
 * Template Name: Kwiktrap Landing Page
 * Description: Custom landing page for Kwiktrap product
 * 
 * @package Ona
 */

// Exit if accessed directly
if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

get_header();
?>

<main class="kwiktrap-landing">
  <section class="hero">
    <h1>Keep storm lines open. Stop floods before they start.</h1>
    <p>Kwiktrap is a one-piece aluminum outlet trap that blocks debris at the source and stays mounted through maintenance cycles.</p>
    <div class="hero-ctas">
      <a class="btn primary" href="#pilot">Request a Pilot</a>
      <a class="btn" href="#product">See the product</a>
    </div>
    <figure class="hero-figure">
      <img src="<?php echo esc_url( content_url( 'uploads/kwiktrap/kwiktrap-hero.jpg' ) ); ?>" alt="Kwiktrap installed inside a catch basin outlet" loading="lazy" />
    </figure>
  </section>

  <section class="value">
    <div class="value-grid">
      <div>
        <h2>Simple</h2>
        <p>Single-piece design. No filters, no consumables, no drama. Installs in minutes.</p>
      </div>
      <div>
        <h2>Durable</h2>
        <p>Aluminum construction that resists corrosion and stands up to vac-truck operations.</p>
      </div>
      <div>
        <h2>Efficient</h2>
        <p>Intercepts floatables and coarse sediment at the outlet so lines keep flowing.</p>
      </div>
      <div>
        <h2>Crew-friendly</h2>
        <p>Mounts with a keyed screw or hanger bar. Designed for tight basins and real-world crews.</p>
      </div>
    </div>
  </section>

  <section class="how">
    <h2>How it works</h2>
    <ol class="steps">
      <li><strong>Mount:</strong> Position Kwiktrap at the outlet using the keyed screw or hanger bar.</li>
      <li><strong>Protect:</strong> The angled face blocks debris while allowing designed flow.</li>
      <li><strong>Maintain:</strong> Crews remove accumulated debris during routine checks. Kwiktrap stays put.</li>
    </ol>
    <div class="media-pair">
      <img src="<?php echo esc_url( content_url( 'uploads/kwiktrap/diagram-front.png' ) ); ?>" alt="Front view diagram of Kwiktrap covering the outlet" loading="lazy" />
      <img src="<?php echo esc_url( content_url( 'uploads/kwiktrap/diagram-side.png' ) ); ?>" alt="Side view diagram showing flow path and debris interception" loading="lazy" />
    </div>
  </section>

  <section class="proof">
    <h2>Built for municipal retrofits</h2>
    <ul class="bullets">
      <li>Compatible with common catch basin geometries.</li>
      <li>Shipped in cartons of 16 for easy dispatch and storage.</li>
      <li>Field-tested installation workflow with standard tools.</li>
    </ul>
    <div class="cta-row">
      <a class="btn primary" href="#product">Product Details</a>
      <a class="btn" href="#pilot">Data & certifications</a>
    </div>
  </section>

  <section id="pilot" class="pilot">
    <h2>Request a pilot</h2>
    <p>Try Kwiktrap on a small set of basins and measure the maintenance savings.</p>
    
    <?php
    // Check if Contact Form 7 is active and has forms
    if ( class_exists( 'WPCF7' ) ) {
        $forms = WPCF7::get_current()->contact_forms();
        if ( ! empty( $forms ) ) {
            // Use Contact Form 7 if available
            echo do_shortcode( '[contact-form-7 id="kwiktrap-pilot" title="Kwiktrap Pilot Request"]' );
        }
    } else {
        // Fallback HTML form
        ?>
        <form action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>" method="post" class="form kwiktrap-pilot-form">
          <input type="hidden" name="action" value="kwiktrap_pilot_request">
          <?php wp_nonce_field( 'kwiktrap_pilot', 'kwiktrap_nonce' ); ?>
          
          <label>Full name<input name="name" type="text" required aria-label="Your full name"></label>
          <label>Work email<input name="email" type="email" required aria-label="Your work email"></label>
          <label>City / Region<input name="city" type="text" required aria-label="Your city or region"></label>
          <label>Estimated basins to retrofit<input name="basins" type="number" min="1" step="1" required aria-label="Estimated number of basins"></label>
          <label>Notes<textarea name="notes" rows="4" placeholder="Tell us about problem areas or maintenance pain points"></textarea></label>
          <button class="btn primary" type="submit">Submit request</button>
        </form>
        <?php
    }
    ?>
  </section>
</main>

<!-- Schema.org JSON-LD -->
<script type="application/ld+json">
{
  "@context": "https://schema.org",
  "@type": "Product",
  "name": "Kwiktrap",
  "description": "One-piece aluminum outlet trap for storm drain catch basins.",
  "brand": {
    "@type": "Brand",
    "name": "Kwiktrap"
  },
  "material": "Aluminum",
  "category": "Stormwater equipment",
  "manufacturer": {
    "@type": "Organization",
    "name": "Kwiktrap Inc.",
    "address": "Surrey, BC, Canada"
  },
  "url": "<?php echo esc_url( home_url( '/' ) ); ?>"
}
</script>

<?php
get_footer();

