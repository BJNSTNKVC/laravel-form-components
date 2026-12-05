export default () => ({
    /**
     * Field label.
     *
     * @type { HTMLLabelElement | HTMLElement }
     */
    $field: undefined,

    /**
     * File input element.
     *
     * @type { HTMLInputElement | HTMLElement }
     */
    $input: undefined,

    /**
     * Field showing the chosen files.
     *
     * @type { HTMLInputElement | HTMLElement }
     */
    $holder: undefined,

    /**
     * Initialize the file.
     *
     * @return { void }
     */
    init() {
        this.$field  = this.$el;
        this.$input  = this.$refs.input;
        this.$holder = this.$refs.holder;

        this.addEventListeners();
    },

    /**
     * Add event listeners to the file.
     *
     * @return { void }
     */
    addEventListeners() {
        this.$input.addEventListener('input', () => {
            this.describe();
            this.validate();
        });
    },

    /**
     * Show the chosen file, how many were chosen, or the starting value.
     *
     * @return { void }
     */
    describe() {
        const files = this.$input.files;

        this.$holder.value = files.length > 1 ? this.chosen.replace(':count', files.length) : (files[0]?.name ?? this.$holder.defaultValue);
    },

    /**
     * Hide a reported error while the file holds a value.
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
     * Set the validation state of the file.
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
     * Validation error, which Livewire may add or remove later.
     *
     * @return { HTMLSpanElement | undefined }
     */
    get $error() {
        return this.$refs.error;
    },

    /**
     * Determine if the file holds no value.
     *
     * @return { Boolean }
     */
    get isEmpty() {
        return this.$input.value === '';
    },

    /**
     * Get the text showing how many files were chosen.
     *
     * @return { String }
     */
    get chosen() {
        return this.$field.dataset.chosen;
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
