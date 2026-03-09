<script lang="ts">
	import type { Snippet } from 'svelte';

	/** Default href when none provided (always rendered in output). */
	const DEFAULT_HREF = '#';
	/** Default target when none provided (always rendered in output). */
	const DEFAULT_TARGET = '';
	/** Default inner text when link has no content (user hasn't typed anything). */
	const DEFAULT_LINK_TEXT = 'Default link';

	interface Props {
		href?: string;
		target?: string;
		content?: string;
		htmlAttributes?: Record<string, string>;
		children?: Snippet;
	}

	let {
		href = DEFAULT_HREF,
		target = DEFAULT_TARGET,
		content = '',
		htmlAttributes = {},
		children,
	}: Props = $props();

	// Always render href and target; fall back to defaults when missing or empty
	let safeHref = $derived((href ?? '').toString().trim() || DEFAULT_HREF);
	let safeTarget = $derived((target ?? '').toString().trim() || DEFAULT_TARGET);
	// Inner content default when user hasn't typed any text
	let displayContent = $derived((content ?? '').toString().trim() || DEFAULT_LINK_TEXT);
</script>

<a {...htmlAttributes} href={safeHref} target={safeTarget}>
	{displayContent}
	{@render children?.()}
</a>
