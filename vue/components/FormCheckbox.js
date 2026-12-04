window.FormCheckbox = {
    props: {
        checkboxId: { type: String, required: true },
        checkboxName: { type: String, default: "" },
        checkboxValue: { type: [String, Number, Boolean], default: "1" },
        checkboxLabel: { type: String, default: "" },
        checkboxClass: { type: String, default: "w3-check" },
        checkboxAttributes: { type: Object, default: () => ({}) }
    },
    template: `
        <p>
            <input
                :id="checkboxId"
                :name="checkboxName || null"
                type="checkbox"
                :value="checkboxValue"
                :class="checkboxClass"
                v-bind="checkboxAttributes"
            >
            <label :for="checkboxId" class="w3-margin-left">{{ checkboxLabel }}</label>
        </p>
    `
};