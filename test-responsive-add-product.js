const { chromium } = require('playwright');

async function testAddProductResponsiveness() {
    const browser = await chromium.launch();
    const context = await browser.newContext();
    const page = await context.newPage();

    // Login credentials (assuming default demo credentials)
    const loginUrl = 'http://127.0.0.1:8000/login';
    const addProductUrl = 'http://127.0.0.1:8000/products/create';
    
    console.log('🔐 Logging in...');
    
    try {
        // Go to login page
        await page.goto(loginUrl);
        await page.waitForLoadState('networkidle');
        
        // Fill login form (adjust selectors based on actual login form)
        await page.fill('input[name="username"]', 'admin');
        await page.fill('input[name="password"]', 'admin123');
        await page.click('button[type="submit"]');
        
        // Wait for redirect to dashboard
        await page.waitForURL('**/home', { timeout: 10000 });
        console.log('✅ Login successful');
        
    } catch (error) {
        console.log('⚠️  Login failed, trying to access Add Product page directly...');
    }

    // Test different viewport sizes
    const viewports = [
        { name: 'Desktop Large', width: 1920, height: 1080 },
        { name: 'Desktop Medium', width: 1366, height: 768 },
        { name: 'Tablet Portrait', width: 768, height: 1024 },
        { name: 'Tablet Landscape', width: 1024, height: 768 },
        { name: 'Mobile Large', width: 414, height: 896 },
        { name: 'Mobile Medium', width: 375, height: 667 },
        { name: 'Mobile Small', width: 320, height: 568 }
    ];

    console.log('\n📱 Testing Add Product Page Responsiveness...\n');

    for (const viewport of viewports) {
        console.log(`Testing ${viewport.name} (${viewport.width}x${viewport.height})`);
        
        try {
            // Set viewport
            await page.setViewportSize({ width: viewport.width, height: viewport.height });
            
            // Navigate to Add Product page
            await page.goto(addProductUrl);
            await page.waitForLoadState('networkidle');
            
            // Take screenshot
            const screenshotPath = `add-product-${viewport.name.toLowerCase().replace(/\s+/g, '-')}.png`;
            await page.screenshot({ 
                path: screenshotPath, 
                fullPage: true 
            });
            
            // Check for responsive elements
            const checks = {
                'Form Container': 'form',
                'Product Name Field': 'input[name="name"]',
                'SKU Field': 'input[name="sku"]',
                'Category Dropdown': 'select[name="category_id"]',
                'Unit Price Field': 'input[name="single_dpp"]',
                'Submit Button': 'button[type="submit"], input[type="submit"]'
            };
            
            console.log(`  📊 Element Visibility Check:`);
            
            for (const [elementName, selector] of Object.entries(checks)) {
                try {
                    const element = await page.locator(selector).first();
                    const isVisible = await element.isVisible();
                    const boundingBox = await element.boundingBox();
                    
                    if (isVisible && boundingBox) {
                        const withinViewport = 
                            boundingBox.x >= 0 && 
                            boundingBox.y >= 0 && 
                            boundingBox.x + boundingBox.width <= viewport.width;
                        
                        console.log(`    ${withinViewport ? '✅' : '⚠️ '} ${elementName}: ${isVisible ? 'Visible' : 'Hidden'}${withinViewport ? '' : ' (Outside viewport)'}`);
                    } else {
                        console.log(`    ❌ ${elementName}: Not found or hidden`);
                    }
                } catch (e) {
                    console.log(`    ❌ ${elementName}: Element not found`);
                }
            }
            
            // Check for horizontal scrolling
            const bodyWidth = await page.evaluate(() => document.body.scrollWidth);
            const hasHorizontalScroll = bodyWidth > viewport.width;
            console.log(`    ${hasHorizontalScroll ? '⚠️ ' : '✅'} Horizontal Scroll: ${hasHorizontalScroll ? 'Required' : 'Not needed'}`);
            
            // Check for mobile menu/navigation
            if (viewport.width <= 768) {
                try {
                    const mobileMenuToggle = await page.locator('.navbar-toggle, .mobile-menu, .hamburger, [data-toggle="collapse"]').first();
                    const isMobileMenuVisible = await mobileMenuToggle.isVisible();
                    console.log(`    ${isMobileMenuVisible ? '✅' : '⚠️ '} Mobile Navigation: ${isMobileMenuVisible ? 'Present' : 'Missing'}`);
                } catch (e) {
                    console.log(`    ⚠️  Mobile Navigation: Could not detect`);
                }
            }
            
            console.log(`    📸 Screenshot saved: ${screenshotPath}\n`);
            
        } catch (error) {
            console.error(`    ❌ Error testing ${viewport.name}: ${error.message}\n`);
        }
    }
    
    console.log('✅ Responsive testing complete!');
    console.log('📸 Screenshots saved in the project root directory');
    
    await browser.close();
}

// Run the test
testAddProductResponsiveness().catch(console.error);