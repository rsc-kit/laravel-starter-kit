import { expect, test } from '@playwright/test';
import { linkMailedTo, logIn, logOut, onSecurityPage, signedUp, someone } from '../support/kit';

test('the profile keeps a new name', async ({ page }) => {
    await signedUp(page);

    await page.goto('/settings/profile');
    await page.getByLabel('Name').filter({ visible: true }).fill('Renamed Person');
    await page.getByTestId('update-profile-button').click();
    await expect(page.getByText('Profile updated.')).toBeVisible();

    await page.reload();
    await expect(page.getByLabel('Name').filter({ visible: true })).toHaveValue('Renamed Person');
});

test('a new email address is unverified until its link is followed', async ({ page }) => {
    await signedUp(page);
    const moved = someone().email;

    await page.goto('/settings/profile');
    await page.getByLabel('Email address').filter({ visible: true }).fill(moved);
    await page.getByTestId('update-profile-button').click();
    await expect(page.getByText('Profile updated.')).toBeVisible();

    // As Laravel's kit does, the change sends nothing; the page offers it.
    await expect(page.getByText('Your email address is unverified.')).toBeVisible();
    await page.getByRole('button', { name: /re-send the verification email/ }).click();
    await expect(page.getByText('A new verification link has been sent')).toBeVisible();

    await page.goto('/dashboard');
    await expect(page).toHaveURL(/\/email\/verify/);

    await page.goto(await linkMailedTo(moved, /verify/));
    await expect(page).toHaveURL(/\/dashboard/);
});

test('the security page asks for the password first, then changes it', async ({ page }) => {
    const user = await signedUp(page);

    await onSecurityPage(page, user);

    await page.getByLabel('Current password').filter({ visible: true }).fill('not-the-password');
    await page.getByLabel('New password').filter({ visible: true }).fill('another-new-password');
    await page.getByLabel('Confirm password').filter({ visible: true }).fill('another-new-password');
    await page.getByTestId('update-password-button').click();
    await expect(page.getByText(/password is incorrect/)).toBeVisible();

    await page.getByLabel('Current password').filter({ visible: true }).fill(user.password);
    await page.getByLabel('New password').filter({ visible: true }).fill('another-new-password');
    await page.getByLabel('Confirm password').filter({ visible: true }).fill('another-new-password');
    await page.getByTestId('update-password-button').click();
    await expect(page.getByText('Password updated.')).toBeVisible();

    await logOut(page);
    await logIn(page, { email: user.email, password: 'another-new-password' });
    await expect(page).toHaveURL(/\/dashboard/);
});

test('a deleted account cannot sign in again', async ({ page }) => {
    const user = await signedUp(page);

    await page.goto('/settings/profile');
    await page.getByTestId('delete-user-button').click();
    await page.getByRole('dialog').getByPlaceholder('Password').fill('not-the-password');
    await page.getByTestId('confirm-delete-user-button').click();
    await expect(page.getByRole('dialog').getByText(/password is incorrect/)).toBeVisible();

    await page.getByRole('dialog').getByPlaceholder('Password').fill(user.password);
    await page.getByTestId('confirm-delete-user-button').click();
    await expect(page).toHaveURL(/\/$/);

    await logIn(page, user);
    await expect(page.getByText('These credentials do not match our records.')).toBeVisible();
});

test('the appearance setting survives a reload', async ({ page }) => {
    await signedUp(page);

    await page.goto('/settings/appearance');
    await page.getByRole('button', { name: 'Dark' }).click();
    await expect(page.locator('html')).toHaveClass(/dark/);

    await page.reload();
    await expect(page.locator('html')).toHaveClass(/dark/);

    await page.getByRole('button', { name: 'Light' }).click();
    await expect(page.locator('html')).not.toHaveClass(/dark/);
});
