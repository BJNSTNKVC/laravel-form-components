export default () => ({
    /**
     * Field label.
     *
     * @type { HTMLLabelElement | HTMLElement }
     */
    $field: undefined,

    /**
     * Input element.
     *
     * @type { HTMLInputElement | HTMLElement }
     */
    $input: undefined,

    /**
     * Listener reacting to a choice anywhere on the page.
     *
     * @type { (event: Event) => void }
     */
    listener: undefined,

    /**
     * Initialize the radio.
     *
     * @return { void }
     */
    init() {
        this.$field   = this.$el;
        this.$input   = this.$refs.input;
        this.listener = (event) => this.choose(event);

        this.addEventListeners();
    },

    /**
     * Add event listeners to the radio.
     *
     * @return { void }
     */
    addEventListeners() {
        document.addEventListener('input', this.listener);
    },

    /**
     * Remove the event listeners once the radio leaves the page.
     *
     * @return { void }
     */
    destroy() {
        document.removeEventListener('input', this.listener);
    },

    /**
     * Validate the radio when an option of its group is chosen.
     *
     * @param { Event } event
     *
     * @return { void }
     */
    choose(event) {
        if (this.belongs(event.target)) {
            this.validate();
        }
    },

    /**
     * Hide a reported error once the group holds a value.
     *
     * @return { void }
     */
    validate() {
        if (this.isNotInteractive || !this.$error) {
            return;
        }

        this.state(this.isEmpty ? 'invalid' : 'valid');
    },

    /**
     * Set the validation state of the radio.
     *
     * @param { 'valid' | 'invalid' } state
     *
     * @return { void }
     */
    state(state) {
        this.$field.toggleAttribute('invalid', state === 'invalid');
        this.$error.hidden = state === 'valid';

        if (state === 'invalid') {
            this.$input.setAttribute('aria-invalid', 'true');
            this.$input.setAttribute('aria-describedby', this.$error.id);
        } else {
            this.$input.removeAttribute('aria-invalid');
            this.$input.removeAttribute('aria-describedby');
        }
    },

    /**
     * Determine if an element is a radio of the same group.
     *
     * @param { EventTarget | null } element
     *
     * @return { Boolean }
     */
    belongs(element) {
        return element instanceof HTMLInputElement
            && element.type === 'radio'
            && element.name === this.$input.name
            && element.form === this.$input.form;
    },

    /**
     * Validation error, which Livewire may add or remove later.
     *
     * @return { HTMLSpanElement | undefined }
     */
    get $error() {
        return this.$refs.error;
    },

    /**
     * Determine if no radio of the group is chosen.
     *
     * @return { Boolean }
     */
    get isEmpty() {
        return ![...document.querySelectorAll('input[type="radio"]:checked')].some((radio) => this.belongs(radio));
    },

    /**
     * Determine if errors disappear on input.
     *
     * @return { Boolean }
     */
    get isInteractive() {
        return 'interactive' in this.$field.dataset;
    },

    /**
     * Determine if errors stay on input.
     *
     * @return { Boolean }
     */
    get isNotInteractive() {
        return !this.isInteractive;
    }
});
