import axios from 'axios'

export async function login(email, password) {
  const response = await axios.post('/api/login', { email, password }, {
    headers: { Accept: 'application/json' },
  })

  return response.data
}
export async function getCurrentUser(token) {
  const response = await axios.get('/api/user', {
    headers: {
      Accept: 'application/json',
      Authorization: `Bearer ${token}`,
    },
  })

  return response.data
}
export async function logout(token) {
  await axios.post('/api/logout', null, {
    headers: {
      Accept: 'application/json',
      Authorization: `Bearer ${token}`,
    },
  })
}
export async function getPropertyPrices(costs, token) {
  const response = await axios.get('/api/property/prices', {
    params: costs,
    headers: {
      Accept: 'application/json',
      Authorization: `Bearer ${token}`,
    },
  })

  return response.data.data
}
export async function lookupPropertyAddress(shortCode, token) {
  const response = await axios.get('/api/property/address-from-short', {
    params: { short_address: shortCode },
    headers: {
      Accept: 'application/json',
      Authorization: `Bearer ${token}`,
    },
  })

  return response.data.data
}
export async function createPolicy(payload, token) {
  const response = await axios.post("/api/policies", payload, {
    headers: {
      Accept: "application/json",
      Authorization: `Bearer ${token}`,
    },
  });

  return response.data.data;
}
export async function refreshPolicyPayment(yasminaPolicyId, token) {
  const response = await axios.post(
    `/api/policies/${yasminaPolicyId}/refresh-payment`,
    null,
    {
      headers: {
        Accept: 'application/json',
        Authorization: `Bearer ${token}`,
      },
    },
  )

  return response.data.data
}
export async function getPolicies(params, token) {
  const response = await axios.get('/api/policies', {
    params,
    headers: {
      Accept: 'application/json',
      Authorization: `Bearer ${token}`,
    },
  })

  return response.data
}
export async function getPolicy(id, token) {
  const response = await axios.get(`/api/policies/${id}`, {
    headers: {
      Accept: 'application/json',
      Authorization: `Bearer ${token}`,
    },
  })

  return response.data.data
}
export async function getPolicyReport(token) {
  const response = await axios.get('/api/reports/policies', {
    headers: {
      Accept: 'application/json',
      Authorization: `Bearer ${token}`,
    },
  })

  return response.data.data
}
export async function logins(email, password)
{
    const response =await axios.post('/api/login',{email,password},
        {headers:{Accept:'application/json'},
    } )
    return response.data;
}
  