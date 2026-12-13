<script setup>
import { ref, reactive } from "vue";
import { createPolicy, lookupPropertyAddress } from "./api.js";
import { markIssued } from "./quote.js";
import FieldError from "./FieldError.vue";
const address = reactive({
  street_name: "",
  district_name: "",
  city_name: "",
  building_number: "",
  unit_number: "",
  zip_code: "",
  additional_number: "",
});
const props = defineProps({
  offer: { type: Object, required: true },
  costs: { type: Object, required: true },
});

const customerName = ref("");
const customerEmail = ref("");
const customerNameAr = ref("");
const customerPhone = ref("");
const customerBirthdate = ref("");
const customerGender = ref("");
const customerNationality = ref("");
const customerIdNumber = ref("");
const buildingAge = ref("");
const buildingType = ref("");
const buildingArea = ref("");
const shortAddress = ref("");
const addressError = ref("");
const isLookingUp = ref(false);
const iban = ref("");
const startDate = ref("");
const agreedToTerms = ref(false);
const isSubmitting = ref(false);
const submitError = ref("");
const fieldErrors = ref({});
const issuedPolicy = ref(null);

async function handleIssuePolicy() {
  if (isSubmitting.value || isLookingUp.value || issuedPolicy.value) return;

  submitError.value = "";
  fieldErrors.value = {};
  isSubmitting.value = true;

  try {
    const token = sessionStorage.getItem("authToken");
    const payload = buildPolicyPayload();

    issuedPolicy.value = await createPolicy(payload, token);
    markIssued(issuedPolicy.value.id);
    window.scrollTo(0, 0);
  } catch (error) {
    const response = error.response;

    if (response?.status === 422) {
      fieldErrors.value = response.data.errors ?? {};
    }

    submitError.value = response?.data?.message ?? "Could not issue the policy.";
  } finally {
    isSubmitting.value = false;
  }
}

async function handleAddressLookup() {
  addressError.value = "";

  if (!shortAddress.value) {
    addressError.value = "Enter a short address code.";
    return;
  }

  isLookingUp.value = true;

  try {
    const token = sessionStorage.getItem("authToken");
    const result = await lookupPropertyAddress(shortAddress.value, token);

    Object.assign(address, result);
  } catch (error) {
    const status = error.response?.status;

    if (status === 404) {
      addressError.value = "Address not found. Enter it manually.";
    } else if (status === 422) {
      addressError.value = "Enter four letters followed by four digits.";
    } else {
      addressError.value = "Could not look up the address. Enter it manually.";
    }
  } finally {
    isLookingUp.value = false;
  }
}
function buildPolicyPayload() {
  return {
    insurance_provider: props.offer.provider,
    ...props.costs,

    personal_details: {
      name: customerName.value,
      name_ar: customerNameAr.value,
      email: customerEmail.value,
      phone_number: customerPhone.value,
      birthdate: customerBirthdate.value,
      gender: customerGender.value,
      nationality: customerNationality.value.toUpperCase(),
      nationality_id: customerIdNumber.value,
    },

    building_details: {
      building_age: buildingAge.value,
      building_type: buildingType.value,
      apartment_size: buildingArea.value,
    },

    address: { ...address },
    iban: iban.value.toUpperCase(),
    start_date: startDate.value,
    has_agreed_to_terms_and_conditions: agreedToTerms.value,
  };
}
</script>

<template>
  <section class="page-panel">
    <RouterLink to="/">← Back to offers</RouterLink>
    <template v-if="!issuedPolicy">
      <h2>Create policy</h2>

      <p>Insurer: {{ offer.name }}</p>
      <FieldError :messages="fieldErrors['insurance_provider']" />
      <p>Quoted price: {{ offer.price }} SAR</p>
      <p v-if="costs.property_cost">Property value: {{ costs.property_cost }}</p>
      <FieldError :messages="fieldErrors['property_cost']" />
      <p v-if="costs.contents_cost">Contents value: {{ costs.contents_cost }}</p>
      <FieldError :messages="fieldErrors['contents_cost']" />

      <form @submit.prevent="handleIssuePolicy">
        <label for="customer-name">Full name</label>
        <input id="customer-name" v-model="customerName" type="text" required />
        <FieldError :messages="fieldErrors['personal_details.name']" />
        <label for="customer-email">Email</label>
        <input id="customer-email" v-model="customerEmail" type="email" required />
        <FieldError :messages="fieldErrors['personal_details.email']" />
        <label for="customer-name-ar">Full name in Arabic</label>
        <input id="customer-name-ar" v-model="customerNameAr" type="text" required />
        <FieldError :messages="fieldErrors['personal_details.name_ar']" />
        <label for="customer-phone">Phone number</label>
        <input
          id="customer-phone"
          v-model="customerPhone"
          type="tel"
          placeholder="+966512345678"
          required
        />
        <FieldError :messages="fieldErrors['personal_details.phone_number']" />

        <label for="customer-birthdate">Date of birth</label>
        <input id="customer-birthdate" v-model="customerBirthdate" type="date" required />
        <FieldError :messages="fieldErrors['personal_details.birthdate']" />
        <label for="customer-gender">Gender</label>
        <select id="customer-gender" v-model="customerGender" required>
          <option disabled value="">Select gender</option>
          <option value="M">Male</option>
          <option value="F">Female</option>
        </select>
        <FieldError :messages="fieldErrors['personal_details.gender']" />

        <label for="customer-nationality">Nationality code</label>
        <input
          id="customer-nationality"
          v-model.trim="customerNationality"
          type="text"
          placeholder="JO"
          required
        />
        <FieldError :messages="fieldErrors['personal_details.nationality']" />

        <label for="customer-id-number">National ID, Iqama, or passport number</label>
        <input
          id="customer-id-number"
          v-model.trim="customerIdNumber"
          type="text"
          maxlength="20"
          required
        />
        <FieldError :messages="fieldErrors['personal_details.nationality_id']" />
        <fieldset>
          <legend>Building details</legend>

          <label for="building-age">Building age (years)</label>
          <input
            id="building-age"
            v-model.number="buildingAge"
            type="number"
            min="0"
            step="1"
            required
          />
          <FieldError :messages="fieldErrors['building_details.building_age']" />

          <label for="building-type">Building type</label>
          <select id="building-type" v-model="buildingType" required>
            <option disabled value="">Select building type</option>
            <option value="apartment">Apartment</option>
            <option value="villa">Villa</option>
            <option value="private_accommodation">Private accommodation</option>
          </select>
          <FieldError :messages="fieldErrors['building_details.building_type']" />
          <label for="building-area">Floor area (m²)</label>
          <input
            id="building-area"
            v-model.number="buildingArea"
            type="number"
            min="0"
            step="1"
            required
          />
          <FieldError :messages="fieldErrors['building_details.apartment_size']" />
        </fieldset>
        <fieldset>
          <legend>Property address</legend>
          <label for="short-address">Short address code</label>
          <input
            id="short-address"
            v-model.trim="shortAddress"
            placeholder="RRRC7866"
            :disabled="isLookingUp"
          />

          <button type="button" :disabled="isLookingUp" @click="handleAddressLookup">
            {{ isLookingUp ? "Looking up…" : "Look up address" }}
          </button>

          <p v-if="addressError" role="alert">{{ addressError }}</p>

          <label for="street-name">Street name</label>
          <input id="street-name" v-model.trim="address.street_name" required />
          <FieldError :messages="fieldErrors['address.street_name']" />
          <label for="district-name">District</label>
          <input id="district-name" v-model.trim="address.district_name" required />
          <FieldError :messages="fieldErrors['address.district_name']" />
          <label for="city-name">City</label>
          <input id="city-name" v-model.trim="address.city_name" required />
          <FieldError :messages="fieldErrors['address.city_name']" />
          <label for="building-number">Building number</label>
          <input id="building-number" v-model.trim="address.building_number" required />
          <FieldError :messages="fieldErrors['address.building_number']" />
          <label for="unit-number">Unit number</label>
          <input id="unit-number" v-model.trim="address.unit_number" required />
          <FieldError :messages="fieldErrors['address.unit_number']" />
          <label for="zip-code">Postal code</label>
          <input id="zip-code" v-model.trim="address.zip_code" required />
          <FieldError :messages="fieldErrors['address.zip_code']" />
          <label for="additional-number">Additional number</label>
          <input id="additional-number" v-model.trim="address.additional_number" required />
          <FieldError :messages="fieldErrors['address.additional_number']" />
        </fieldset>
        <fieldset>
          <legend>Policy options</legend>

          <label for="policy-iban">Saudi IBAN</label>
          <input
            id="policy-iban"
            v-model.trim="iban"
            type="text"
            maxlength="24"
            placeholder="SA…"
            required
          />

          <FieldError :messages="fieldErrors['iban']" />

          <label for="policy-start-date">Policy start date</label>
          <input id="policy-start-date" v-model="startDate" type="date" required />
          <FieldError :messages="fieldErrors['start_date']" />
          <label>
            <input v-model="agreedToTerms" type="checkbox" required />
            I agree to the terms and conditions.
          </label>
          <FieldError :messages="fieldErrors['has_agreed_to_terms_and_conditions']" />
        </fieldset>
        <button type="submit" :disabled="isSubmitting || isLookingUp || !!issuedPolicy">
          {{ isSubmitting ? "Issuing…" : "Issue policy" }}
        </button>

        <p v-if="submitError" role="alert">{{ submitError }}</p>
      </form>
    </template>
    <div v-else class="policy-summary" role="status">
      <h3>Policy Summary</h3>

      <p>Policy Number: {{ issuedPolicy.id }}</p>
      <p>Insurer: {{ offer.name }}</p>
      <p>Final Price: {{ issuedPolicy.price }} SAR</p>
      <p>Status: {{ issuedPolicy.status === 'paid' ? 'Paid' : 'Awaiting payment' }}</p>

      <a
        v-if="issuedPolicy.payment_link"
        :href="issuedPolicy.payment_link"
      >
        Pay Now
      </a>
    </div>
  </section>
</template>




















<style scoped>
form,
fieldset {
  display: grid;
  gap: 0.5rem;
  min-width: 0;
}

form {
  max-width: 42rem;
}

fieldset {
  margin: 0.75rem 0;
  padding: 0.75rem;
}

input:not([type='checkbox']),
select {
  box-sizing: border-box;
  width: 100%;
  min-width: 0;
  min-height: 2.5rem;
}

button {
  justify-self: start;
  min-height: 2.5rem;
}
.policy-summary {
  margin-top: 20px;
  padding: 20px;
  border: 1px solid #ddd;
  border-radius: 8px;
}

.policy-summary a {
  display: inline-block;
  padding: 10px 20px;
  background-color: #2563eb;
  color: white;
  text-decoration: none;
  border-radius: 6px;
}
</style>
