const calm = matchMedia('(prefers-reduced-motion: reduce)');

document.addEventListener('alpine:init', () => {
    // The top card of the deck. Drag it, use the buttons, or press the arrow keys.
    Alpine.data('card', (id) => ({
        x: 0,
        start: null,
        gone: false,

        get style() {
            const moving = this.start !== null;

            return {
                transform: `translateX(${this.x}px) rotate(${this.x / 25}deg)`,
                transition: moving || calm.matches ? 'none' : 'transform .3s ease-out',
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

    // Flips through the favorites before landing on the one that was picked
    Alpine.data('reel', (posters, final) => ({
        poster: final,
        spinning: false,

        init() {
            if (calm.matches || posters.length < 2) return;

            this.spinning = true;
            let turn = 0;
            const next = () => {
                if (turn === 14) {
                    this.poster = final;
                    this.spinning = false;

                    return;
                }

                this.poster = posters[turn % posters.length];
                setTimeout(next, 60 + turn ** 2);
                turn++;
            };
            next();
        },
    }));
});
