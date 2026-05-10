// Centralized Motion presets.
//
// Rule (docs/27, docs/28):
//   - Pages must not declare ad-hoc animation values.
//   - Use shared wrappers: AnimatedPage, FadeIn, AnimatedList, Modal.
//   - Animation must respect prefers-reduced-motion.
//   - Animation must NOT be used on financial values, posting screens, or print.

export const FADE_IN = {
  initial: { opacity: 0, y: 4 },
  animate: { opacity: 1, y: 0 },
  exit: { opacity: 0, y: 4 },
  transition: { duration: 0.2, ease: 'easeOut' },
};

export const SLIDE_UP = {
  initial: { opacity: 0, y: 8 },
  animate: { opacity: 1, y: 0 },
  exit: { opacity: 0, y: 8 },
  transition: { duration: 0.2, ease: 'easeOut' },
};

export const MODAL_BACKDROP = {
  initial: { opacity: 0 },
  animate: { opacity: 1 },
  exit: { opacity: 0 },
  transition: { duration: 0.15 },
};

export const LIST_STAGGER = {
  animate: {
    transition: { staggerChildren: 0.04 },
  },
};

export const LIST_ITEM = {
  initial: { opacity: 0, y: 4 },
  animate: { opacity: 1, y: 0 },
  transition: { duration: 0.18, ease: 'easeOut' },
};
