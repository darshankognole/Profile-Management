window.FormSection = {
    props: {
        sectionId: { type: String, default: "" },
        sectionTitle: { type: String, required: true },
        sectionNumber: { type: [String, Number], default: "" },
        sectionClass: { type: String, default: "w3-white w3-card w3-round-large w3-padding-large w3-margin-bottom" }
    },
    template: `
        <section :id="sectionId || null" :class="sectionClass" :aria-labelledby="sectionId ? sectionId + '-heading' : null">
            <h3 v-if="sectionTitle" :id="sectionId ? sectionId + '-heading' : null" class="w3-large w3-margin-bottom">
                <span v-if="sectionNumber" class="w3-tag w3-blue w3-round w3-margin-right">{{ sectionNumber }}</span>{{ sectionTitle }}
            </h3>
            <slot></slot>
        </section>
    `
};