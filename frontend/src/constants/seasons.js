// Optional seasons / crop tags useful for agri-trading reporting.
// Used as an optional filter on sales reports (docs/27).

export const SEASONS = Object.freeze({
  RABI: 'rabi',
  KHARIF: 'kharif',
  YEAR_ROUND: 'year_round',
});

export const SEASON_LABELS = Object.freeze({
  [SEASONS.RABI]: 'Rabi',
  [SEASONS.KHARIF]: 'Kharif',
  [SEASONS.YEAR_ROUND]: 'Year-round',
});
