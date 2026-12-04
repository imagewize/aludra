/**
 * Dynamic block: render.php prints the SVG, sanitised on every render, so the
 * saved markup is only the block comment with its attributes. That is what
 * lets the SVG survive the editor in a pattern, where a core/html block's
 * content is dropped since WordPress 7.1.
 */
export default function Save() {
	return null;
}
