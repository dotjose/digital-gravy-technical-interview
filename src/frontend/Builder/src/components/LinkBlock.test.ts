import { describe, it, expect } from 'vitest';
import { render } from '@testing-library/svelte';
import LinkBlock from './LinkBlock.svelte';

describe('LinkBlock Component', () => {
    it('renders href and target correctly', () => {
        const { getByText } = render(LinkBlock, {
            props: {
                href: '/about',
                target: '_blank',
                content: 'About us',
            },
        });

        const link = getByText('About us').closest('a');

        expect(link).not.toBeNull();
        expect(link?.getAttribute('href')).toBe('/about');
        expect(link?.getAttribute('target')).toBe('_blank');
        expect(link?.textContent?.trim()).toBe('About us');
    });

    it('applies htmlAttributes (id, class, style)', () => {
        const { getByText } = render(LinkBlock, {
            props: {
                content: 'Home',
                htmlAttributes: {
                    id: 'home-link',
                    class: 'nav-link',
                    style: 'color: red;',
                },
            },
        });

        const link = getByText('Home').closest('a');

        expect(link).not.toBeNull();
        expect(link?.getAttribute('id')).toBe('home-link');
        expect(link?.getAttribute('class')).toBe('nav-link');
        expect(link?.getAttribute('style')).toBe('color: red;');
        expect(link?.textContent?.trim()).toBe('Home');
    });

    it('defaults to href="#" and target="" when not provided', () => {
        const { getByText } = render(LinkBlock, {
            props: { content: 'Default Link' },
        });

        const link = getByText('Default Link').closest('a');

        expect(link).not.toBeNull();
        expect(link?.getAttribute('href')).toBe('#');
        expect(link?.getAttribute('target')).toBe('');
        expect(link?.textContent?.trim()).toBe('Default Link');
    });

    it('render content correctly', () => {
        const { container } = render(LinkBlock, {
            props: { content: 'Simple Link' },
        });

        const link = container.querySelector('a');

        expect(link).not.toBeNull();
        expect(link?.textContent?.trim()).toBe('Simple Link');
    });

    it('shows default inner text when content is empty', () => {
        const { getByText } = render(LinkBlock, {
            props: {},
        });

        const link = getByText('Default link').closest('a');

        expect(link).not.toBeNull();
        expect(link?.getAttribute('href')).toBe('#');
        expect(link?.getAttribute('target')).toBe('');
    });
});
