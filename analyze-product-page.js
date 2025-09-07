const { chromium } = require('playwright');

(async () => {
  console.log('🚀 Starting browser automation...');
  
  const browser = await chromium.launch({ headless: false }); // headed so you can see it
  const page = await browser.newPage();
  
  try {
    console.log('📱 Navigating to localhost:8000...');
    await page.goto('http://127.0.0.1:8000', { waitUntil: 'networkidle' });
    
    // Take initial screenshot
    await page.screenshot({ path: 'homepage.png', fullPage: true });
    console.log('📸 Homepage screenshot saved as homepage.png');
    
    // Look for login or product links
    const pageContent = await page.content();
    console.log('📄 Page title:', await page.title());
    
    // Check if we need to login first
    const hasLoginForm = await page.locator('input[type="password"]').count() > 0;
    if (hasLoginForm) {
      console.log('🔐 Login form detected - you may need to login first');
      await page.screenshot({ path: 'login-page.png' });
    }
    
    // Look for product-related navigation
    const productLinks = await page.locator('a').filter({ hasText: /product/i }).count();
    console.log(`🔍 Found ${productLinks} product-related links`);
    
    // Try to find "Add Product" or similar links
    const addProductLink = page.locator('a').filter({ hasText: /add.*product/i }).first();
    const addProductExists = await addProductLink.count() > 0;
    
    if (addProductExists) {
      console.log('➕ Found "Add Product" link, clicking...');
      await addProductLink.click();
      await page.waitForLoadState('networkidle');
      
      // Take screenshot of Add Product page
      await page.screenshot({ path: 'add-product-page.png', fullPage: true });
      console.log('📸 Add Product page screenshot saved as add-product-page.png');
      
      // Analyze the form
      const formElements = await page.locator('form input, form select, form textarea').count();
      console.log(`📝 Form has ${formElements} input elements`);
      
      // Check for validation messages or errors
      const errorMessages = await page.locator('.error, .invalid, .alert-danger').count();
      if (errorMessages > 0) {
        console.log(`⚠️  Found ${errorMessages} error/warning elements`);
      }
      
      // Check responsive design
      await page.setViewportSize({ width: 375, height: 667 }); // mobile size
      await page.screenshot({ path: 'add-product-mobile.png', fullPage: true });
      console.log('📱 Mobile view screenshot saved as add-product-mobile.png');
      
    } else {
      console.log('❌ Could not find "Add Product" link on this page');
    }
    
  } catch (error) {
    console.error('❌ Error:', error.message);
    await page.screenshot({ path: 'error-screenshot.png' });
  }
  
  console.log('✅ Analysis complete! Check the PNG files for screenshots.');
  await browser.close();
})();