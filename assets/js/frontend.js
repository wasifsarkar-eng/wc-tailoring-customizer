/* =====================
   SVG HOVER SYNC
===================== */
document.querySelectorAll('.field').forEach(field => {
  const svg = document.getElementById(field.dataset.target);
  if (!svg) return;

  svg.classList.add('svg-measure');

  const on = () => {
    field.classList.add('active');
    svg.classList.add('active');
  };

  const off = () => {
    field.classList.remove('active');
    svg.classList.remove('active');
  };

  field.addEventListener('mouseenter', on);
  field.addEventListener('mouseleave', off);
  svg.addEventListener('mouseenter', on);
  svg.addEventListener('mouseleave', off);
});

/* =====================
   FRONT / BACK MODEL
===================== */
const frontModel = document.getElementById('BackGirl_svg__d_long_with_sleeves_front');
const backModel  = document.getElementById('BackGirl_svg__d_long_with_sleeves_back');

document.querySelectorAll('.field').forEach(field => {
  const isBack = field.classList.contains('back-measure');

  field.addEventListener('mouseenter', () => {
    if (!frontModel || !backModel) return;
    if (isBack) {
      frontModel.style.opacity = '0';
      backModel.style.opacity = '1';
    } else {
      frontModel.style.opacity = '1';
      backModel.style.opacity = '0';
    }
  });
});

document.querySelector('.tailoring')?.addEventListener('mouseleave', () => {
  if (!frontModel || !backModel) return;
  frontModel.style.opacity = '1';
  backModel.style.opacity = '0';
});

/* =====================
   MODAL + UNITS
===================== */
/* =====================
   MODAL STATE
===================== */
const modal = document.querySelector('.measurement-modal');
const modalTitle = modal.querySelector('.modal-title');
const modalMedia = modal.querySelector('.modal-media');
const modalInput = modal.querySelector('.modal-input');
const modalUnit = modal.querySelector('.modal-unit');
const modalSave = modal.querySelector('.modal-save');
const modalClose = modal.querySelector('.modal-close');

let activeField = null;
let currentUnit = 'in';
let valueInInches = null;

/* =====================
   UNIT HELPERS
===================== */
const cmToIn = cm => +(cm / 2.54).toFixed(1);
const inToCm = inch => +(inch * 2.54).toFixed(1);

/* =====================
   OPEN MODAL
===================== */
document.querySelectorAll('.field').forEach(field => {
  field.addEventListener('click', () => {
    activeField = field;

    const label = field.dataset.label;
    const media = field.dataset.media;
    const storedValue = field.dataset.value;
    const minValue = field.dataset.min ? parseFloat(field.dataset.min) : null;
    const maxValue = field.dataset.max ? parseFloat(field.dataset.max) : null;

    modalTitle.textContent = label;

    // Reset unit state
    currentUnit = 'in';
    modalUnit.textContent = 'in';
    valueInInches = storedValue ? parseFloat(storedValue) : null;

    modalInput.value = storedValue ? storedValue : '';

    // Display min/max constraints
    let rangeText = '';
    if (minValue !== null && maxValue !== null) {
      rangeText = `Valid range: ${minValue}" - ${maxValue}"`;
    } else if (minValue !== null) {
      rangeText = `Minimum: ${minValue}"`;
    } else if (maxValue !== null) {
      rangeText = `Maximum: ${maxValue}"`;
    }
    
    const rangeDisplay = modal.querySelector('.range-display');
    if (rangeDisplay) {
      rangeDisplay.textContent = rangeText;
      rangeDisplay.style.display = rangeText ? 'block' : 'none';
    }

    // Load media (image or video)
    modalMedia.innerHTML = '';
    if (media) {
      if (media.endsWith('.mp4')) {
        modalMedia.innerHTML = `<video src="${media}" autoplay muted loop controls></video>`;
      } else {
        modalMedia.innerHTML = `<img src="${media}" alt="${label}">`;
      }
    }

    modal.hidden = false;
  });
});

/* =====================
   CLOSE MODAL (NO SAVE)
===================== */
modalClose.addEventListener('click', () => {
  modal.hidden = true;
  activeField = null;
});

/* =====================
   UNIT TOGGLE
===================== */
modal.querySelectorAll('.unit-toggle button').forEach(btn => {
  btn.addEventListener('click', () => {
    if (btn.classList.contains('active')) return;

    modal.querySelectorAll('.unit-toggle button').forEach(b => b.classList.remove('active'));
    btn.classList.add('active');

    const newUnit = btn.dataset.unit;

    if (valueInInches !== null) {
      modalInput.value = newUnit === 'cm'
        ? inToCm(valueInInches)
        : valueInInches;
    }

    currentUnit = newUnit;
    modalUnit.textContent = newUnit;
  });
});

/* =====================
   INPUT TRACKING
===================== */
modalInput.addEventListener('input', () => {
  const val = parseFloat(modalInput.value);
  if (isNaN(val)) return;

  valueInInches = currentUnit === 'in'
    ? val
    : cmToIn(val);
});

/* =====================
   SAVE BUTTON (AUTHORITATIVE)
===================== */
modalSave.addEventListener('click', () => {
  if (!activeField || valueInInches === null) return;

  // Validate min/max
  const minValue = activeField.dataset.min ? parseFloat(activeField.dataset.min) : null;
  const maxValue = activeField.dataset.max ? parseFloat(activeField.dataset.max) : null;

  if (minValue !== null && valueInInches < minValue) {
    alert(`Minimum value for ${activeField.dataset.label} is ${minValue}"`);
    return;
  }

  if (maxValue !== null && valueInInches > maxValue) {
    alert(`Maximum value for ${activeField.dataset.label} is ${maxValue}"`);
    return;
  }

  const key = activeField.dataset.target.replace('BackGirl_svg__', '');

  // Persist value
  activeField.dataset.value = valueInInches;
  activeField.classList.remove('error');

  // Update visible label
  const labelEl = activeField.querySelector('.field-label');
  labelEl.innerHTML = `${activeField.dataset.label}: <span class="value">${valueInInches}"</span>`;

  // Hidden WooCommerce input
  let hidden = document.querySelector(`input[name="wctc_measurements[${key}]"]`);
  if (!hidden) {
    hidden = document.createElement('input');
    hidden.type = 'hidden';
    hidden.name = `wctc_measurements[${key}]`;
    document.querySelector('form.cart')?.appendChild(hidden);
  }
  hidden.value = valueInInches;

  modal.hidden = true;
  activeField = null;
});

// const modal = document.querySelector('.measurement-modal');
// const modalTitle = modal.querySelector('.modal-title');
// const modalInput = modal.querySelector('.modal-input');
// const modalUnit = modal.querySelector('.modal-unit');
// const modalClose = modal.querySelector('.modal-close');

// let activeField = null;
// let valueInCm = null;
// let currentUnit = 'cm';

// const cmToIn = cm => +(cm / 2.54).toFixed(1);
// const inToCm = inch => +(inch * 2.54).toFixed(1);

// /* open modal */
// document.querySelectorAll('.field').forEach(field => {
//   field.addEventListener('click', () => {
//     activeField = field;
//     modalTitle.textContent = field.dataset.label;
//     modalUnit.textContent = currentUnit;
//     modalInput.value = field.dataset.value
//       ? (currentUnit === 'cm' ? field.dataset.value : cmToIn(field.dataset.value))
//       : '';
//     modal.hidden = false;
//   });
// });

// /* close modal */
// modalClose.addEventListener('click', () => modal.hidden = true);
// modal.querySelector('.modal-overlay').addEventListener('click', () => modal.hidden = true);

// /* unit toggle */
// modal.querySelectorAll('.unit-toggle button').forEach(btn => {
//   btn.addEventListener('click', () => {
//     if (btn.classList.contains('active')) return;

//     modal.querySelectorAll('.unit-toggle button').forEach(b => b.classList.remove('active'));
//     btn.classList.add('active');

//     const newUnit = btn.dataset.unit;
//     if (valueInCm !== null) {
//       modalInput.value = newUnit === 'in' ? cmToIn(valueInCm) : valueInCm;
//     }

//     currentUnit = newUnit;
//     modalUnit.textContent = newUnit;
//   });
// });

// /* input change */
// modalInput.addEventListener('input', () => {
//   const val = parseFloat(modalInput.value);
//   if (isNaN(val)) return;
//   valueInCm = currentUnit === 'cm' ? val : inToCm(val);
// });

// /* save */
// modalInput.addEventListener('change', () => {
//   if (!activeField || valueInCm === null) return;

//   const key = activeField.dataset.target.replace('BackGirl_svg__', '');
//   activeField.dataset.value = valueInCm;
//   activeField.classList.remove('error');

//   let hidden = document.querySelector(`input[name="wctc_measurements[${key}]"]`);
//   if (!hidden) {
//     hidden = document.createElement('input');
//     hidden.type = 'hidden';
//     hidden.name = `wctc_measurements[${key}]`;
//     document.querySelector('form.cart')?.appendChild(hidden);
//   }
//   hidden.value = valueInCm;
// });

/* =====================
   PHOTO SIZE VALIDATION
===================== */
const photoInput = document.querySelector('#wctc_customization_photo');
if (photoInput) {
  photoInput.addEventListener('change', () => {
    const file = photoInput.files[0];
    if (!file) return;

    const maxSizeBytes = 2 * 1024 * 1024 * 1024; // 2 GB
    if (file.size > maxSizeBytes) {
      alert('The selected file exceeds the 2 GB maximum size. Please choose a smaller file.');
      photoInput.value = ''; 
    }
  });
}

/* =====================
   REQUIRED VALIDATION
===================== */
document.querySelector('form.cart')?.addEventListener('submit', e => {
  let error = false;

  document.querySelectorAll('.field[data-required="1"]').forEach(field => {
    if (!field.dataset.value) {
      field.classList.add('error');
      error = true;
    }
  });

  if (error) {
    e.preventDefault();
    alert('Please complete all required measurements.');
  }
});
