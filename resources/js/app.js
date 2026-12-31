const calm = matchMedia('(prefers-reduced-motion: reduce)');

document.addEventListener('alpine:init', () => {
    // The movie you're voting on. Drag the picture, use the buttons, or press the arrow keys.
    Alpine.data('card', (id) => ({
        x: 0,
        start: null,
        gone: false,

        get style() {
            const moving = this.start !== null;

            return {
                transform: `translateX(${this.x}px)`,
                transition: moving || calm.matches ? 'none' : 'transform .45s ease-in-out',
            };
        },

        grab(event) {
            if (this.gone || event.button) return;

            this.start = event.clientX;
        },

        drag(event) {
            if (this.start === null) return;

            this.x = event.clientX - this.start;

            // Not before it moves, or links on the card stop working
            if (Math.abs(this.x) > 5 && ! this.$el.hasPointerCapture(event.pointerId)) {
                this.$el.setPointerCapture(event.pointerId);
            }
        },

        drop() {
            if (this.start === null) return;

            this.start = null;
            Math.abs(this.x) > 110 ? this.answer(this.x > 0) : (this.x = 0);
        },

        async answer(wants) {
            if (this.gone) return;

            this.gone = true;
            this.x = wants ? innerWidth : -innerWidth;

            try {
                await this.$wire.rate(id, wants);
            } finally {
                // Still here means it didn't go through, so put the card back
                this.gone = false;
                this.x = 0;
            }
        },

        key(event, wants) {
            if (event.target.closest('input, select, textarea, dialog') || document.querySelector('dialog[open]')) return;

            event.preventDefault();
            this.answer(wants);
        },
    }));

    // A row of stills. The one at `at` is in focus.
    Alpine.data('strip', (movies) => ({
        movies,
        at: 0,

        distance(i) {
            const steps = (i - this.at + movies.length) % movies.length;

            return steps > movies.length / 2 ? steps - movies.length : steps;
        },

        place(i) {
            return { '--d': this.distance(i), '--far': Math.abs(this.distance(i)) };
        },

        focus(i) {
            this.at = (i + movies.length) % movies.length;
        },
    }));

    // Flips through the favorites before landing on the one that was picked
    Alpine.data('reel', (stills, final) => ({
        still: final,
        spinning: false,

        init() {
            if (calm.matches || stills.length < 2) return;

            this.spinning = true;
            let turn = 0;
            const next = () => {
                if (turn === 14) {
                    this.still = final;
                    this.spinning = false;

                    return;
                }

                this.still = stills[turn % stills.length];
                setTimeout(next, 60 + turn ** 2);
                turn++;
            };
            next();
        },
    }));
});
