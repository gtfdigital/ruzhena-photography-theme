/**
 * @jest-environment jsdom
 */

'use strict';

// ---------------------------------------------------------------------------
// Helpers — DOM utilities extracted from homepage.js logic under test
// ---------------------------------------------------------------------------

function initStepsAccordion(steps) {
  steps.forEach((step, i) => {
    if (i === 0) step.classList.add('is-open');
    step.addEventListener('click', () => step.classList.toggle('is-open'));
  });
}

function detectOnLight(element) {
  if (!element) return false;
  return !!element.closest('.section--cream');
}

function buildRevealObserverCallback(io) {
  return function (entries) {
    entries.forEach((entry) => {
      if (entry.isIntersecting) {
        const delay = parseInt(entry.target.dataset.delay || '0', 10);
        setTimeout(() => entry.target.classList.add('in'), delay);
        io.unobserve(entry.target);
      }
    });
  };
}

// ---------------------------------------------------------------------------
// Steps accordion
// ---------------------------------------------------------------------------
describe('Steps accordion', () => {
  let container;

  beforeEach(() => {
    container = document.createElement('ol');
    for (let i = 0; i < 3; i++) {
      const li = document.createElement('li');
      li.className = 'step';
      container.appendChild(li);
    }
    document.body.appendChild(container);
  });

  afterEach(() => {
    document.body.removeChild(container);
  });

  test('first step gets is-open on init', () => {
    const steps = Array.from(container.querySelectorAll('.step'));
    initStepsAccordion(steps);
    expect(steps[0].classList.contains('is-open')).toBe(true);
  });

  test('subsequent steps do not get is-open on init', () => {
    const steps = Array.from(container.querySelectorAll('.step'));
    initStepsAccordion(steps);
    expect(steps[1].classList.contains('is-open')).toBe(false);
    expect(steps[2].classList.contains('is-open')).toBe(false);
  });

  test('clicking a closed step opens it', () => {
    const steps = Array.from(container.querySelectorAll('.step'));
    initStepsAccordion(steps);
    steps[1].click();
    expect(steps[1].classList.contains('is-open')).toBe(true);
  });

  test('clicking an open step closes it', () => {
    const steps = Array.from(container.querySelectorAll('.step'));
    initStepsAccordion(steps);
    steps[0].click();
    expect(steps[0].classList.contains('is-open')).toBe(false);
  });

  test('clicking toggles repeatedly', () => {
    const steps = Array.from(container.querySelectorAll('.step'));
    initStepsAccordion(steps);
    steps[1].click(); // open
    steps[1].click(); // close
    expect(steps[1].classList.contains('is-open')).toBe(false);
  });
});

// ---------------------------------------------------------------------------
// Cursor on-light detection
// ---------------------------------------------------------------------------
describe('Cursor on-light detection', () => {
  let dark, cream;

  beforeEach(() => {
    dark = document.createElement('section');
    dark.className = 'section section--ink';

    cream = document.createElement('section');
    cream.className = 'section section--cream';

    const innerDark = document.createElement('p');
    dark.appendChild(innerDark);

    const innerCream = document.createElement('p');
    cream.appendChild(innerCream);

    document.body.appendChild(dark);
    document.body.appendChild(cream);
  });

  afterEach(() => {
    document.body.removeChild(dark);
    document.body.removeChild(cream);
  });

  test('element inside section--ink returns false', () => {
    const el = dark.querySelector('p');
    expect(detectOnLight(el)).toBe(false);
  });

  test('element inside section--cream returns true', () => {
    const el = cream.querySelector('p');
    expect(detectOnLight(el)).toBe(true);
  });

  test('section--cream element itself returns true', () => {
    expect(detectOnLight(cream)).toBe(true);
  });

  test('null element returns false', () => {
    expect(detectOnLight(null)).toBe(false);
  });
});

// ---------------------------------------------------------------------------
// Reveal — IntersectionObserver callback
// ---------------------------------------------------------------------------
describe('Scroll reveal callback', () => {
  let el;
  const mockUnobserve = jest.fn();
  const mockIo = { unobserve: mockUnobserve };

  beforeEach(() => {
    jest.useFakeTimers();
    el = document.createElement('div');
    el.className = 'reveal';
    document.body.appendChild(el);
    mockUnobserve.mockClear();
  });

  afterEach(() => {
    document.body.removeChild(el);
    jest.useRealTimers();
  });

  test('adds "in" class when intersecting with zero delay', () => {
    const callback = buildRevealObserverCallback(mockIo);
    callback([{ isIntersecting: true, target: el }]);
    jest.runAllTimers();
    expect(el.classList.contains('in')).toBe(true);
  });

  test('adds "in" class after data-delay milliseconds', () => {
    el.dataset.delay = '200';
    const callback = buildRevealObserverCallback(mockIo);
    callback([{ isIntersecting: true, target: el }]);

    jest.advanceTimersByTime(100);
    expect(el.classList.contains('in')).toBe(false);

    jest.advanceTimersByTime(100);
    expect(el.classList.contains('in')).toBe(true);
  });

  test('does not add "in" class when not intersecting', () => {
    const callback = buildRevealObserverCallback(mockIo);
    callback([{ isIntersecting: false, target: el }]);
    jest.runAllTimers();
    expect(el.classList.contains('in')).toBe(false);
  });

  test('calls unobserve after intersection', () => {
    const callback = buildRevealObserverCallback(mockIo);
    callback([{ isIntersecting: true, target: el }]);
    expect(mockUnobserve).toHaveBeenCalledWith(el);
  });

  test('does not call unobserve when not intersecting', () => {
    const callback = buildRevealObserverCallback(mockIo);
    callback([{ isIntersecting: false, target: el }]);
    expect(mockUnobserve).not.toHaveBeenCalled();
  });
});
