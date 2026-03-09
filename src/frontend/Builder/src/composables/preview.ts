import { replaceTemplates } from '@utilities/DynamicContentProcessor';
import type { Source } from '@utilities/DynamicContentProcessor';

const LINK_BLOCK_NAME = 'dg-interview/link';

/**
 * Ensures <a> tags for the link block have href and target so CodeMirror and
 * preview always show full HTML (e.g. href="#" target="" when missing).
 */
export function normalizeLinkBlockDefaults(html: string): string {
	return html.replace(/<a(\s)([^>]*?)>/g, (_, space, rest) => {
		if (!rest.includes(`data-dg-block-name="${LINK_BLOCK_NAME}"`)) {
			return `<a${space}${rest}>`;
		}
		let injected = '';
		if (!/href\s*=/.test(rest)) injected += 'href="#" ';
		if (!/target\s*=/.test(rest)) injected += 'target="" ';
		return injected ? `<a${space}${injected}${rest}>` : `<a${space}${rest}>`;
	});
}

/**
 * Renders the editor content into the preview iframe.
 *
 * - Normalizes link blocks so missing href/target get defaults (so preview
 *   always shows <a href="#" target="..."> even if editor HTML omitted them).
 * - Resolves dynamic expressions (e.g. {this.slug}) in text and attributes
 *   via replaceTemplates(content, sources). Defaults stay when attribute is missing.
 * - Writes a full HTML document so the iframe has a consistent DOM.
 */
export function renderPreview(
	iframe: HTMLIFrameElement | undefined,
	content: string,
	sources: Source[],
): void {
	const doc = iframe?.contentDocument;
	if (!doc) return;

	const withDefaults = normalizeLinkBlockDefaults(content);
	const resolved = replaceTemplates(withDefaults, sources);
	const html = `<!DOCTYPE html><html><head><meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1"></head><body>${resolved}</body></html>`;

	doc.open();
	doc.write(html);
	doc.close();
}
