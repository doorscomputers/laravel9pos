const { chromium } = require('playwright');

async function testAddProductResponsiveness() {
    const browser = await chromium.launch();
    const context = await browser.newContext();
    const page = await context.newPage();

    const baseUrl = 'http://127.0.0.1:8000';
    const loginUrl = `${baseUrl}/login`;
    const addProductUrl = `${baseUrl}/products/create`;
    
    console.log('🔐 Attempting to access Add Product page...');
    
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
            
            // Navigate to Add Product page (will redirect to login if not authenticated)
            await page.goto(addProductUrl);
            await page.waitForLoadState('networkidle');
            
            // Check if we're on login page or add product page
            const currentUrl = page.url();
            const isLoginPage = currentUrl.includes('/login');
            const pageType = isLoginPage ? 'Login Page' : 'Add Product Page';
            
            console.log(`  📄 Current Page: ${pageType}`);
            
            // Take screenshot
            const screenshotPath = `${pageType.toLowerCase().replace(/\s+/g, '-')}-${viewport.name.toLowerCase().replace(/\s+/g, '-')}.png`;
            await page.screenshot({ 
                path: screenshotPath, 
                fullPage: true 
            });
            
            // Get page title and check for errors
            const title = await page.title();
            const hasErrorText = await page.locator('text=error').count() > 0 || 
                                 await page.locator('text=500').count() > 0 ||
                                 await page.locator('text=Error').count() > 0;
            
            console.log(`  📄 Page Title: "${title}"`);
            console.log(`  ${hasErrorText ? '❌' : '✅'} Page Status: ${hasErrorText ? 'Has errors' : 'Loaded successfully'}`);
            
            // Check for horizontal scrolling
            const bodyWidth = await page.evaluate(() => document.body.scrollWidth);
            const hasHorizontalScroll = bodyWidth > viewport.width;
            console.log(`  ${hasHorizontalScroll ? '⚠️ ' : '✅'} Horizontal Scroll: ${hasHorizontalScroll ? 'Required' : 'Not needed'}`);
            
            if (isLoginPage) {
                // Test login page responsiveness
                const loginElements = {
                    'Login Form': 'form, .login-form',
                    'Username Field': 'input[name="username"], input[name="email"], input[type="email"]',
                    'Password Field': 'input[name="password"], input[type="password"]',
                    'Login Button': 'button[type="submit"], input[type="submit"]'
                };
                
                console.log(`  📊 Login Page Element Visibility Check:`);
                
                for (const [elementName, selector] of Object.entries(loginElements)) {
                    try {
                        const element = await page.locator(selector).first();
                        const isVisible = await element.isVisible();
                        const boundingBox = isVisible ? await element.boundingBox() : null;
                        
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
            } else {
                // Test add product page responsiveness
                const productElements = {
                    'Product Form': 'form, .product-form',
                    'Product Name Field': 'input[name="name"], #name',
                    'SKU Field': 'input[name="sku"], #sku',
                    'Category Dropdown': 'select[name="category_id"], #category_id',
                    'Unit Field': 'select[name="unit_id"], #unit_id',
                    'Purchase Price': 'input[name="single_dpp"], #single_dpp',
                    'Selling Price': 'input[name="single_dsp"], #single_dsp',
                    'Submit Button': 'button[type="submit"], input[type="submit"]'
                };
                
                console.log(`  📊 Add Product Page Element Visibility Check:`);
                
                for (const [elementName, selector] of Object.entries(productElements)) {
                    try {
                        const element = await page.locator(selector).first();
                        const isVisible = await element.isVisible();
                        const boundingBox = isVisible ? await element.boundingBox() : null;
                        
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
            }
            
            // Check for mobile menu/navigation on smaller screens
            if (viewport.width <= 768) {
                try {
                    const mobileMenuSelectors = [
                        '.navbar-toggle',
                        '.mobile-menu',
                        '.hamburger',
                        '[data-toggle="collapse"]',
                        '.btn-navbar',
                        '.menu-toggle',
                        '.sidebar-toggle',
                        '.small-view-button'
                    ];
                    
                    let mobileMenuFound = false;
                    for (const selector of mobileMenuSelectors) {
                        const element = await page.locator(selector);
                        if (await element.count() > 0 && await element.first().isVisible()) {
                            mobileMenuFound = true;
                            break;
                        }
                    }
                    console.log(`    ${mobileMenuFound ? '✅' : '⚠️ '} Mobile Navigation: ${mobileMenuFound ? 'Present' : 'Not detected'}`);
                } catch (e) {
                    console.log(`    ⚠️  Mobile Navigation: Could not detect`);
                }
            }
            
            // Check for responsive CSS classes
            try {
                const bodyClasses = await page.evaluate(() => document.body.className);
                const hasBootstrap = bodyClasses.includes('bootstrap') || 
                                  await page.locator('.container, .container-fluid, .row, .col-md, .col-sm, .col-xs').count() > 0;
                const hasTailwind = bodyClasses.includes('tw-') || 
                                  await page.locator('[class*="tw-"]').count() > 0;
                
                console.log(`    📱 CSS Framework: ${hasBootstrap ? 'Bootstrap' : ''}${hasBootstrap && hasTailwind ? ' + ' : ''}${hasTailwind ? 'Tailwind' : ''}${!hasBootstrap && !hasTailwind ? 'Custom/Other' : ''}`);
            } catch (e) {
                console.log(`    📱 CSS Framework: Could not detect`);
            }
            
            console.log(`    📸 Screenshot saved: ${screenshotPath}\n`);
            
        } catch (error) {
            console.error(`    ❌ Error testing ${viewport.name}: ${error.message}\n`);
        }
    }
    
    console.log('✅ Add Product Page responsive testing complete!');
    console.log('📸 Screenshots saved in the project root directory');
    console.log('💡 Note: Page redirected to login (authentication required)');
    
    await browser.close();
}

// Run the test
testAddProductResponsiveness().catch(console.error);