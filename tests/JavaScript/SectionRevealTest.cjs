'use strict';

const { test } = require('node:test');
const assert = require('node:assert/strict');
const fs = require('node:fs');
const path = require('node:path');
const vm = require('node:vm');
const source = fs.readFileSync(path.join(__dirname, '../../public/js/penyu.js'), 'utf8');

class Events {
    listeners = new Map();
    addEventListener(type, handler) {
        if (!this.listeners.has(type)) this.listeners.set(type, new Set());
        this.listeners.get(type).add(handler);
    }
    removeEventListener(type, handler) { this.listeners.get(type)?.delete(handler); }
    emit(type, target = this) { [...(this.listeners.get(type) || [])].forEach(handler => handler({ type, target })); }
    count(type) { return this.listeners.get(type)?.size || 0; }
}

class Section {
    children = [];
    animations = [];
    constructor({ parent = null, classes = [], attributes = [], bottom = 100, throws = false } = {}) {
        this.parentElement = parent;
        parent?.children.push(this);
        this.classes = new Set(classes);
        this.attributes = new Set(attributes);
        this.bottom = bottom;
        this.throws = throws;
    }
    matches(selector) {
        return selector.split(',').some(part => {
            const s = part.trim();
            return s.startsWith('.') ? this.classes.has(s.slice(1)) : this.attributes.has(s.slice(1, -1));
        });
    }
    closest(selector) { return this.matches(selector) ? this : this.parentElement?.closest(selector) || null; }
    contains(child) { return !!child && (child === this || this.children.some(item => item.contains(child))); }
    querySelector(selector) {
        for (const child of this.children) {
            if (child.matches(selector)) return child;
            const match = child.querySelector(selector);
            if (match) return match;
        }
        return null;
    }
    getBoundingClientRect() { return { bottom: this.bottom }; }
    animate(frames, options) {
        if (this.throws) throw new Error('Animation unavailable');
        let resolve, reject;
        const animation = {
            frames, options, cancellations: 0,
            finished: new Promise((yes, no) => { resolve = yes; reject = no; }),
            resolve: () => resolve(),
            reject: () => reject(new Error('Animation interrupted')),
            cancel() { this.cancellations++; reject(new Error('Animation cancelled')); },
        };
        this.animations.push(animation);
        return animation;
    }
}

function setup(sections, options = {}) {
    const document = new Events();
    document.activeElement = options.focus || null;
    document.documentElement = { dataset: { motion: options.off ? 'off' : 'live' } };
    document.querySelector = () => null;
    document.querySelectorAll = selector => selector.includes('#main-content section') ? sections : [];
    const window = new Events();
    window.innerWidth = options.width || 1440;
    const reduced = new Events(); reduced.matches = !!options.reduced;
    const forced = new Events(); forced.matches = !!options.forced;
    window.matchMedia = query => query.includes('prefers-reduced-motion') ? reduced : query.includes('forced-colors') ? forced : new Events();
    const observers = [];
    class Observer {
        observed = new Set(); disconnected = false;
        constructor(callback, settings) { this.callback = callback; this.settings = settings; observers.push(this); }
        observe(target) { this.observed.add(target); }
        unobserve(target) { this.observed.delete(target); }
        disconnect() { this.disconnected = true; this.observed.clear(); }
        enter(target, isIntersecting = true) { this.callback([{ target, isIntersecting }]); }
    }
    window.IntersectionObserver = options.noObserver ? undefined : Observer;
    const Element = { prototype: { animate: options.noAnimation ? undefined : Section.prototype.animate } };
    vm.runInNewContext(source, { document, window, Element, IntersectionObserver: Observer, console, Set, Map }, { filename: 'penyu.js' });
    return { document, window, reduced, forced, observer: observers[0], focus(section) {
        document.activeElement = section;
        document.emit('focusin', section);
    } };
}

const flush = async () => { await Promise.resolve(); await Promise.resolve(); };
const assertClean = h => {
    assert.equal(h.observer.disconnected, true);
    assert.equal(h.reduced.count('change'), 0);
    assert.equal(h.forced.count('change'), 0);
    assert.equal(h.window.count('beforeprint'), 0);
    assert.equal(h.window.count('pagehide'), 0);
    assert.equal(h.document.count('focusin'), 1, 'Existing menu focus handler remains');
};

test('intersection starts once, keeps offscreen sections visible, and cleans up after completion', async () => {
    const section = new Section();
    const h = setup([section]);
    assert.equal(section.animations.length, 0);
    assert.equal(h.observer.settings.threshold, 0);
    assert.equal(h.observer.settings.rootMargin, '0px 0px -48px 0px');
    h.observer.enter(section, false);
    assert.equal(section.animations.length, 0);
    h.observer.enter(section);
    h.observer.enter(section);
    assert.equal(section.animations.length, 1);
    const a = section.animations[0];
    assert.equal(a.frames[0].transform, 'translateY(20px)');
    assert.equal(a.frames[0].opacity, 0.35);
    assert.equal(a.frames[1].transform, 'none');
    assert.equal(a.options.duration, 450);
    assert.equal(a.options.fill, 'none');
    a.resolve(); await flush();
    assert.equal(a.cancellations, 1, 'No retained animation effect');
    assertClean(h);
});

test('mobile uses the shorter upward distance', async () => {
    const section = new Section(); const h = setup([section], { width: 320 });
    h.observer.enter(section);
    assert.equal(section.animations[0].frames[0].transform, 'translateY(12px)');
    section.animations[0].resolve(); await flush(); assertClean(h);
});

test('only the outer content block runs; hero, status, hidden, passed and error blocks skip', async () => {
    const outer = new Section(); const nested = new Section({ parent: outer });
    const hero = new Section({ attributes: ['data-enter'] }); const heroChild = new Section({ parent: hero });
    const details = new Section({ classes: ['visit-details'] }); const chapter = new Section({ parent: details });
    const error = new Section({ classes: ['error-summary'] });
    const state = new Section({ classes: ['state-panel'] });
    const alert = new Section({ attributes: ['role="alert"'] });
    const status = new Section({ attributes: ['role="status"'] });
    const hidden = new Section({ attributes: ['hidden'] });
    const passed = new Section({ bottom: -1 });
    const errorContainer = new Section(); new Section({ parent: errorContainer, attributes: ['data-error-summary'] });
    const h = setup([outer, nested, hero, heroChild, details, chapter, error, state, alert, status, hidden, passed, errorContainer]);
    assert.deepEqual([...h.observer.observed], [outer, chapter]);
    h.observer.enter(outer); h.observer.enter(chapter);
    outer.animations[0].resolve(); chapter.animations[0].resolve(); await flush(); assertClean(h);
});

test('focus before setup or while pending prevents a later reveal', async () => {
    const alreadyFocused = new Section(); assert.equal(setup([alreadyFocused], { focus: alreadyFocused }).observer, undefined);
    const section = new Section(); const input = new Section({ parent: section }); const h = setup([section]);
    h.focus(input); h.observer.enter(section);
    assert.equal(section.animations.length, 0); await flush(); assertClean(h);
});

test('focus while running cancels only the owned reveal, with no replay', async () => {
    const section = new Section(); const h = setup([section]);
    h.observer.enter(section); h.focus(section); h.observer.enter(section); await flush();
    assert.equal(section.animations.length, 1); assert.equal(section.animations[0].cancellations, 1); assertClean(h);
});

test('disabled motion and missing APIs leave the baseline unchanged', () => {
    for (const option of ['off', 'reduced', 'forced', 'noObserver', 'noAnimation']) {
        const section = new Section(); const h = setup([section], { [option]: true });
        assert.equal(h.observer, undefined, option); assert.equal(section.animations.length, 0);
    }
});

test('live preferences cancel pending and running targets, even after switching back', async () => {
    for (const preference of ['reduced', 'forced']) {
        const first = new Section(); const next = new Section(); const h = setup([first, next]);
        h.observer.enter(first);
        h[preference].matches = true; h[preference].emit('change');
        h[preference].matches = false; h[preference].emit('change');
        h.observer.enter(next); await flush();
        assert.equal(first.animations[0].cancellations, 1); assert.equal(next.animations.length, 0); assertClean(h);
    }
});

test('failed setup and rejected animation still release observers and listeners', async () => {
    const failed = new Section({ throws: true }); const first = setup([failed]);
    first.observer.enter(failed); assertClean(first);
    const rejected = new Section(); const second = setup([rejected]);
    second.observer.enter(rejected); rejected.animations[0].reject(); await flush(); assertClean(second);
});

test('print and pagehide finish running and unseen targets without replay', async () => {
    for (const event of ['beforeprint', 'pagehide']) {
        const first = new Section(); const next = new Section(); const h = setup([first, next]);
        h.observer.enter(first); h.window.emit(event); h.observer.enter(next); await flush();
        assert.equal(first.animations[0].cancellations, 1); assert.equal(next.animations.length, 0); assertClean(h);
    }
});
