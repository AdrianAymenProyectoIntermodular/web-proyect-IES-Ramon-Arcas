/**
 * Pictogramas propios para los sellos de la portada. No reproducen los logos
 * oficiales (Erasmus+, eTwinning, IB son marcas registradas y su uso requiere
 * autorización); si el centro los tiene autorizados, pueden sustituir a estos.
 */
import type { ReactElement } from 'react';

export type SealKind = 'erasmus' | 'etwinning' | 'bi' | 'digital' | 'fp';

const PATHS: Record<SealKind, ReactElement> = {
  // Europa: círculo de estrellas
  erasmus: (
    <g fill="currentColor">
      {Array.from({ length: 12 }, (_, i) => {
        const a = (i / 12) * 2 * Math.PI;
        return <circle key={i} cx={24 + 14 * Math.cos(a)} cy={24 + 14 * Math.sin(a)} r={2.4} />;
      })}
    </g>
  ),
  // Dos centros hermanados
  etwinning: (
    <g fill="none" stroke="currentColor" strokeWidth={3} strokeLinecap="round">
      <circle cx={17} cy={24} r={9} />
      <circle cx={31} cy={24} r={9} />
    </g>
  ),
  // Birrete
  bi: (
    <g fill="currentColor">
      <path d="M24 10 4 19l20 9 20-9z" />
      <path d="M12 24v8c0 3 5.5 6 12 6s12-3 12-6v-8l-12 5.5z" />
      <rect x={40} y={19} width={2.5} height={13} rx={1.2} />
    </g>
  ),
  // Pantalla con cursor
  digital: (
    <g fill="none" stroke="currentColor" strokeWidth={3} strokeLinejoin="round" strokeLinecap="round">
      <rect x={7} y={10} width={34} height={22} rx={3} />
      <path d="M18 38h12M24 32v6M17 21l4 4-4 4M25 29h7" />
    </g>
  ),
  // Engranaje
  fp: (
    <g fill="none" stroke="currentColor" strokeWidth={3} strokeLinecap="round">
      <circle cx={24} cy={24} r={7} />
      {Array.from({ length: 8 }, (_, i) => {
        const a = (i / 8) * 2 * Math.PI;
        return (
          <line
            key={i}
            x1={24 + 11 * Math.cos(a)}
            y1={24 + 11 * Math.sin(a)}
            x2={24 + 16 * Math.cos(a)}
            y2={24 + 16 * Math.sin(a)}
          />
        );
      })}
    </g>
  ),
};

export function SealIcon({ kind, className }: { kind: SealKind; className?: string }) {
  return (
    <svg className={className} viewBox="0 0 48 48" width={48} height={48} aria-hidden="true" focusable="false">
      {PATHS[kind]}
    </svg>
  );
}
