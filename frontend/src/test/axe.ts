import axe from 'axe-core';

/**
 * Auditoría WCAG 2.1 A/AA con axe-core sobre el DOM renderizado.
 * jsdom no calcula estilos reales, así que el contraste de color se revisa
 * aparte (tokens documentados en docs/proyecto-intermodular.md).
 */
export async function axeViolations(container: Element = document.body): Promise<string[]> {
  const result = await axe.run(container, {
    runOnly: { type: 'tag', values: ['wcag2a', 'wcag2aa', 'wcag21a', 'wcag21aa'] },
    rules: { 'color-contrast': { enabled: false } },
  });
  return result.violations.map((v) => `${v.id}: ${v.help} (${v.nodes.map((n) => n.target.join(' ')).join(', ')})`);
}
