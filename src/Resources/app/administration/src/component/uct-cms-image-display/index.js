import template from './uct-cms-image-display.html.twig';
import './uct-cms-image-display.scss';

const SNIPPETS = 'sw-cms.elements.ultimateCmsTools.imageDisplay';

// Keep these lists in sync with src/Core/ImageDisplay.php (storefront validation).
const FITS = ['cover', 'contain', 'scale-down', 'fill'];
const BACKGROUND_FITS = ['cover', 'contain', 'fill'];
const POSITIONS = ['center', 'top', 'bottom', 'left', 'right', 'top-left', 'top-right', 'bottom-left', 'bottom-right'];
const RATIOS = ['original', '1-1', '4-3', '3-4', '3-2', '2-3', '16-9', '21-9'];
const PRODUCT_MODES = ['standard', 'cover', 'contain'];

function configField(key, fallback) {
    return {
        get() {
            return this.element?.config?.[key]?.value || fallback;
        },
        set(value) {
            this.element.config[key] = { source: 'static', value: value || fallback };
            this.$emit('element-update', this.element);
        },
    };
}

/** Config bindings for elements using <uct-cms-image-display>. Missing keys on saved pages mean 'default'. */
Shopware.Mixin.register('uct-image-display', {
    computed: {
        uctImageFit: configField('imageFit', 'default'),
        uctImagePosition: configField('imagePosition', 'default'),
        uctImageRatio: configField('imageRatio', 'default'),
        // Product elements pass Shopware's own product box image mode.
        uctProductDisplayMode: {
            get() {
                return this.element?.config?.displayMode?.value || this.uctDefaultDisplayMode;
            },
            set(value) {
                this.element.config.displayMode = { source: 'static', value: value || this.uctDefaultDisplayMode };
                this.$emit('element-update', this.element);
            },
        },
        uctDefaultDisplayMode() {
            const registry = Shopware.Service('cmsService').getCmsElementRegistry();
            return registry[this.element?.type]?.defaultConfig?.displayMode?.value || 'standard';
        },
    },
});

/**
 * Image display settings.
 * variant: 'frame' (fit, position, frame ratio), 'image' (fit, position),
 * 'background' (CSS background size and position) or 'product' (Shopware product image mode).
 */
Shopware.Component.register('uct-cms-image-display', {
    template,

    props: {
        variant: { type: String, default: 'frame' },
        fit: { type: String, default: 'default' },
        position: { type: String, default: 'default' },
        ratio: { type: String, default: 'default' },
        // Fit the element uses when 'default' is selected, shown in the option label.
        defaultFit: { type: String, default: '' },
    },

    emits: ['update:fit', 'update:position', 'update:ratio'],

    computed: {
        isProduct() {
            return this.variant === 'product';
        },

        showRatio() {
            return this.variant === 'frame';
        },

        showPosition() {
            // A stretched image or a frame shaped like the image leaves nothing to position.
            return !this.isProduct && this.fit !== 'fill' && !(this.showRatio && this.ratio === 'original');
        },

        fitOptions() {
            if (this.isProduct) {
                return PRODUCT_MODES.map(value => this.option(value, `productModes.${value}`));
            }
            const fits = this.variant === 'background' ? BACKGROUND_FITS : FITS;
            const defaultLabel = this.defaultFit
                ? this.$t(`${SNIPPETS}.fits.defaultWith`, { fit: this.$tc(`${SNIPPETS}.fitNames.${this.defaultFit}`) })
                : this.$tc(`${SNIPPETS}.fits.default`);

            return [
                { value: 'default', label: defaultLabel },
                ...fits.map(value => this.option(value, `fits.${value}`)),
            ];
        },

        positionOptions() {
            return ['default', ...POSITIONS].map(value => this.option(value, `positions.${value}`));
        },

        ratioOptions() {
            return ['default', ...RATIOS].map(value => this.option(value, `ratios.${value}`));
        },

        fitHelp() {
            if (this.isProduct) {
                return this.$tc(`${SNIPPETS}.productModeHelp`);
            }
            return this.$tc(this.variant === 'background' ? `${SNIPPETS}.backgroundFitHelp` : `${SNIPPETS}.fitHelp`);
        },
    },

    methods: {
        option(value, key) {
            return { value, label: this.$tc(`${SNIPPETS}.${key}`) };
        },
    },
});
