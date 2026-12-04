window.FormRadio = {
    props: {
        radioName: { type: String, required: true },
        options: { type: Array, default: () => [] },
        selected: { type: [String, Number], default: "" },
        radioClass: { type: String, default: "w3-radio" },
        direction: { type: String, default: "horizontal" },
        radioAttributes: { type: Object, default: () => ({}) }
    },
    template: `
        <div :class="direction === 'vertical' ? 'w3-container' : 'w3-row'">
            <label
                v-for="(option, index) in options"
                :key="option.value ?? index"
                :class="direction === 'vertical' ? 'w3-block w3-margin-bottom' : 'w3-margin-right'"
            >
                <input
                    type="radio"
                    :name="radioName"
                    :value="option.value"
                    :checked="String(selected) === String(option.value)"
                    :class="radioClass"
                    v-bind="radioAttributes"
                >
                {{ option.label }}
            </label>
        </div>
    `
};
