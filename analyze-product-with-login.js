const { chromium } = require('playwright');

(async () => {
  console.log('🚀 Starting browser automation with login...');
  
  const browser = await chromium.launch({ headless: false, slowMo: 1000 }); // headed and slow for demo
  const page = await browser.newPage();
  
  try {
    console.log('📱 Navigating to localhost:8000...');
    await page.goto('http://127.0.0.1:8000', { waitUntil: 'networkidle' });
    
    // Click "Sign In" button
    console.log('🔐 Clicking Sign In...');
    await page.click('text=Sign In');
    await page.waitForLoadState('networkidle');
    
    // Take screenshot of login page
    await page.screenshot({ path: 'login-page.png', fullPage: true });
    console.log('📸 Login page screenshot saved as login-page.png');
    
    // Check for default admin credentials in database seeders
    console.log('🔑 Attempting login with demo credentials...');
    
    // Try email instead of username
    await page.fill('input[name="username"], input[name="email"], input[type="email"]', 'admin@example.com');
    await page.fill('input[type="password"]', '123456');
    
    // Click login button
    await page.click('button[type="submit"], input[type="submit"], .btn-primary');
    await page.waitForLoadState('networkidle');
    
    // Take screenshot after login attempt
    await page.screenshot({ path: 'after-login.png', fullPage: true });
    console.log('📸 After login screenshot saved as after-login.png');
    
    // Check if login was successful by looking for dashboard elements
    const isDashboard = await page.locator('text=Dashboard, text=Products, text=Inventory').count() > 0;
    
    if (isDashboard) {
      console.log('✅ Login successful! Looking for Products menu...');
      
      // Look for Products menu
      const productsMenu = page.locator('text=Products').first();
      if (await productsMenu.count() > 0) {
        await productsMenu.click();
        await page.waitForTimeout(1000);
        
        // Look for "Add Product" or similar
        const addProductLink = page.locator('text=/Add.*Product/i, text=/New.*Product/i, text=/Create.*Product/i').first();
        
        if (await addProductLink.count() > 0) {
          console.log('➕ Found Add Product link, clicking...');
          await addProductLink.click();
          await page.waitForLoadState('networkidle');
          
          // Take full screenshot of Add Product page
          await page.screenshot({ path: 'add-product-page.png', fullPage: true });
          console.log('📸 Add Product page screenshot saved');
          
          // Analyze the form
          console.log('🔍 Analyzing Add Product form...');
          
          // Count form elements
          const inputs = await page.locator('input').count();
          const selects = await page.locator('select').count();
          const textareas = await page.locator('textarea').count();
          const buttons = await page.locator('button, input[type="submit"]').count();
          
          console.log(`📝 Form analysis:
            - Input fields: ${inputs}
            - Select dropdowns: ${selects}  
            - Text areas: ${textareas}
            - Buttons: ${buttons}`);
          
          // Check for responsive design issues
          console.log('📱 Testing responsive design...');
          await page.setViewportSize({ width: 375, height: 667 }); // iPhone size
          await page.screenshot({ path: 'add-product-mobile.png', fullPage: true });
          
          await page.setViewportSize({ width: 768, height: 1024 }); // Tablet size  
          await page.screenshot({ path: 'add-product-tablet.png', fullPage: true });
          
          console.log('📸 Mobile and tablet screenshots saved');
          
          // Check for common UI issues
          const issues = [];
          
          // Check for overlapping elements
          const overlappingElements = await page.locator('.form-group').evaluateAll(elements => {
            let overlaps = 0;
            elements.forEach(el => {
              const rect = el.getBoundingClientRect();
              if (rect.height < 10) overlaps++; // Very small height indicates overlap
            });
            return overlaps;
          });
          
          if (overlappingElements > 0) {
            issues.push(`${overlappingElements} potentially overlapping form elements`);
          }
          
          // Check for missing labels
          const unlabeledInputs = await page.locator('input:not([aria-label]):not([aria-labelledby])').count();
          if (unlabeledInputs > 0) {
            issues.push(`${unlabeledInputs} inputs without proper labels (accessibility issue)`);
          }
          
          // Check for form validation
          const requiredFields = await page.locator('input[required], select[required]').count();
          console.log(`✅ Found ${requiredFields} required fields`);
          
          if (issues.length > 0) {
            console.log('⚠️  Potential UI issues found:');
            issues.forEach(issue => console.log(`   - ${issue}`));
          } else {
            console.log('✅ No obvious UI issues detected');
          }
          
        } else {
          console.log('❌ Could not find Add Product link');
          await page.screenshot({ path: 'products-menu.png' });
        }
      } else {
        console.log('❌ Could not find Products menu');
      }
      
    } else {
      console.log('❌ Login failed or dashboard not loaded');
      
      // Check if we're still on login page
      const loginError = await page.locator('.alert-danger, .error, .invalid-feedback').textContent();
      if (loginError) {
        console.log('🚫 Login error:', loginError);
      }
    }
    
  } catch (error) {
    console.error('❌ Error:', error.message);
    await page.screenshot({ path: 'error-screenshot.png' });
  }
  
  console.log('✅ Analysis complete! Check the PNG files for screenshots.');
  
  // Keep browser open for 5 seconds so you can see it
  await page.waitForTimeout(5000);
  await browser.close();
})();