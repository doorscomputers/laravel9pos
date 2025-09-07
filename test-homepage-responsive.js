const { chromium } = require('playwright');

async function testHomepageResponsiveness() {
    const browser = await chromium.launch();
    const context = await browser.newContext();
    const page = await context.newPage();

    const baseUrl = 'http://127.0.0.1:8000';
    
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

    console.log('\n📱 Testing Homepage Responsiveness...\n');

    for (const viewport of viewports) {
        console.log(`Testing ${viewport.name} (${viewport.width}x${viewport.height})`);
        
        try {
            // Set viewport
            await page.setViewportSize({ width: viewport.width, height: viewport.height });
            
            // Navigate to homepage
            await page.goto(baseUrl);
            await page.waitForLoadState('networkidle', { timeout: 10000 });
            
            // Take screenshot
            const screenshotPath = `homepage-${viewport.name.toLowerCase().replace(/\s+/g, '-')}.png`;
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
            
            // Check for basic responsive elements
            const commonElements = {
                'Navigation/Header': 'nav, header, .navbar',
                'Main Content': 'main, .main-content, .content',
                'Footer': 'footer'
            };
            
            console.log(`  📊 Element Visibility Check:`);
            
            for (const [elementName, selector] of Object.entries(commonElements)) {
                try {
                    const element = await page.locator(selector).first();
                    const isVisible = await element.isVisible();
                    console.log(`    ${isVisible ? '✅' : '❌'} ${elementName}: ${isVisible ? 'Visible' : 'Hidden'}`);
                } catch (e) {
                    console.log(`    ⚠️  ${elementName}: Could not detect`);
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
                        '.menu-toggle'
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
            
            console.log(`    📸 Screenshot saved: ${screenshotPath}\n`);
            
        } catch (error) {
            console.error(`    ❌ Error testing ${viewport.name}: ${error.message}\n`);
        }
    }
    
    console.log('✅ Homepage responsive testing complete!');
    console.log('📸 Screenshots saved in the project root directory');
    
    await browser.close();
}

// Run the test
testHomepageResponsiveness().catch(console.error);