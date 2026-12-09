/**
 * Kalkulator wag – wzory jak w arkuszu „kalkulator www Metal Poland.xlsx”.
 * Wymiary w mm, gęstość w kg/dm³, wynik w kg.
 */

const PI = Math.PI;
const SQRT3 = Math.sqrt(3);

// Objętość w mm³ dla każdego kształtu.
const VOLUME = {
  prety_okragly: ({ srednica_zew: d, dlugosc: l }) => PI * (d / 2) ** 2 * l,
  rura_okragla: ({ srednica_zew: d, grubosc_sciany: t, dlugosc: l }) =>
    PI * (d / 2) ** 2 * l - PI * ((2 * t - d) / 2) ** 2 * l,
  tuleja: ({ srednica_zew: d, srednica_wew: di, dlugosc: l }) =>
    PI * (d / 2) ** 2 * l - PI * (di / 2) ** 2 * l,
  prety_szesciokatne: ({ wysokosc: h, dlugosc: l }) =>
    (h / SQRT3) ** 2 * SQRT3 * (3 / 2) * l,
  kwadrat: ({ szerokosc: w, dlugosc: l }) => w ** 2 * l,
  blacha_plaskownik: ({ grubosc: g, szerokosc: w, dlugosc: l }) => g * w * l,
  profil_zamkniety: ({ wysokosc: h, szerokosc: w, grubosc_sciany: t, dlugosc: l }) =>
    h * w * l - (h - 2 * t) * (w - 2 * t) * l,
  katownik: ({ wysokosc: h, szerokosc: w, grubosc_sciany: t, dlugosc: l }) =>
    h * t * l + (w - t) * t * l,
  ceownik: ({ wysokosc: h, szerokosc: w, grubosc_sciany: t, dlugosc: l }) =>
    2 * (w * t * l) + (h - 2 * t) * t * l,
  teownik: ({ wysokosc: h, szerokosc: w, grubosc_sciany: t, dlugosc: l }) =>
    w * t * l + (h - t) * t * l,
  dwuteownik: ({ wysokosc: h, szerokosc: w, grubosc_sciany: t, dlugosc: l }) =>
    2 * (w * t * l) + (h - 2 * t) * t * l,
};

const toNumber = (value) => {
  const normalized = String(value ?? '').replace(/\s/g, '').replace(',', '.');
  if (normalized === '') return NaN;
  return Number(normalized);
};

const format = (value) =>
  value.toLocaleString('pl-PL', { minimumFractionDigits: 2, maximumFractionDigits: 2 });

document.querySelectorAll('.b-calculator .js-calculator').forEach((root) => {
  let shapes = {};
  try {
    shapes = JSON.parse(root.dataset.shapes || '{}');
  } catch (e) {
    return;
  }

  const buttons = Array.from(root.querySelectorAll('[data-shape]'));
  const title = root.querySelector('.js-calculator-title');
  const image = root.querySelector('.js-calculator-image');
  const fields = root.querySelector('.js-calculator-fields');
  const template = root.querySelector('.js-calculator-field-tpl');
  const metal = root.querySelector('.js-calculator-metal');
  const price = root.querySelector('.js-calculator-price');
  const weightOut = root.querySelector('.js-calculator-weight');
  const totalOut = root.querySelector('.js-calculator-total');

  let current = buttons.find((b) => b.classList.contains('is-active'))?.dataset.shape || Object.keys(shapes)[0];

  const calculate = () => {
    const density = toNumber(metal.value);
    const values = {};
    let valid = density > 0;

    fields.querySelectorAll('input[data-field]').forEach((input) => {
      const n = toNumber(input.value);
      if (!(n > 0)) valid = false;
      values[input.dataset.field] = n;
    });

    const volume = valid && VOLUME[current] ? VOLUME[current](values) : NaN;
    const weight = (volume * density) / 1000000;

    if (!(weight > 0) || !Number.isFinite(weight)) {
      weightOut.textContent = '–';
      totalOut.textContent = '–';
      return;
    }

    weightOut.textContent = format(weight);

    const p = toNumber(price.value);
    totalOut.textContent = p > 0 ? format(weight * p) : '–';
  };

  const selectShape = (key) => {
    const shape = shapes[key];
    if (!shape) return;
    current = key;

    buttons.forEach((b) => {
      const active = b.dataset.shape === key;
      b.classList.toggle('is-active', active);
      b.setAttribute('aria-checked', active ? 'true' : 'false');
    });

    title.textContent = shape.name;
    image.src = shape.shape;
    image.alt = shape.name;

    fields.replaceChildren(
      ...Object.entries(shape.fields).map(([fieldKey, label]) => {
        const node = template.content.firstElementChild.cloneNode(true);
        node.querySelector('.__label').textContent = label;
        node.querySelector('input').dataset.field = fieldKey;
        return node;
      })
    );

    calculate();
  };

  buttons.forEach((b) => b.addEventListener('click', () => selectShape(b.dataset.shape)));
  fields.addEventListener('input', calculate);
  price.addEventListener('input', calculate);
  metal.addEventListener('change', calculate);
});
