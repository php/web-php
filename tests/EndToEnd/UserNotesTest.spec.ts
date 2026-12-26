import { test, expect } from '@playwright/test';

const httpHost = process.env.HTTP_HOST;

if (typeof httpHost !== 'string') {
    throw new Error('Environment variable "HTTP_HOST" is not set.');
}

test('manual pages without notes omit the entire notes section', async ({ page }) => {
    await page.goto(`http://${httpHost}/manual/en/function.rtrim.php`);

    await expect(page.locator('#ImproveThisPage')).toBeVisible();
    await expect(page.locator('#usernotes')).toHaveCount(0);
});

test('manual pages with notes show the count and contents', async ({ page }) => {
    await page.goto(`http://${httpHost}/manual/en/class.exception.php`);

    await expect(page.locator('#usernotes .count')).toHaveText('1 note');
    await expect(page.locator('#allnotes .note')).toBeVisible();
});
