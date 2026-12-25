Molar Bear Dental Studio | Premium PHP site

HOW TO RUN (PHP is required, plain "open in browser" / Live Server will not run PHP)
  Option 1: copy this folder into C:\xampp\htdocs\ and open http://localhost/Molar_Bear_Premium_Bootstrap/
  Option 2: in this folder run:  php -S localhost:8000   then open http://localhost:8000/

STRUCTURE
  includes/header.php   <!DOCTYPE>, <head>, top info bar, sticky header, Treatments mega menu, mobile menu
  includes/footer.php   CTA band, footer columns, hours, contact, mobile Call/Book bar, scripts, </html>
  assets/premium.css    premium theme (deep teal + champagne gold)
  assets/site.js        menus, sticky header, scroll animations, contact form demo
  assets/luxe.css       LUXE theme: dark teal + rich gold, Playfair/Poppins/Kaushan fonts,
                        restyles every page (cards, lists, steps, FAQs, header, footer)
  assets/motion.css     animation layer: intro curtain, hero word reveal, glow, sparkles,
                        orbit rings, card tilt, button shine, marquee, WhatsApp button
  assets/motion.js      scroll progress bar, stat counters, parallax, 3D tilt, magnetic buttons
                        (all motion is switched off for visitors with "reduce motion" set)
                        To remove the animations, delete the two motion.* lines in
                        includes/header.php and includes/footer.php.
  treatments.php        all services, grouped (Treatments menu link goes here)
  appointment.php       appointment request form (opens WhatsApp with the details)
  contact.php           contact form (opens WhatsApp) + clinic details
  *.php                 other pages: only the page's own <main> content

Every page looks like this:
  <?php
  $pageTitle = 'About us';
  include __DIR__ . '/includes/header.php';
  ?>
  <main id="main"> ... page content ... </main>
  <?php include __DIR__ . '/includes/footer.php'; ?>

Change a phone number, menu link or footer item once in includes/header.php or
includes/footer.php and every page updates. The active menu link is highlighted
automatically from the current file name.

NOTES
  The contact and appointment forms have no server mail handler: a valid form opens
  WhatsApp (to +91 96652 35716) with the details filled in, ready to send.
  To receive them by email instead, add a PHP mail handler.
  Clinic claims, reviews and contact details have not been independently verified.
