import { currentUser } from './auth.js'

export function getQuote() {
  const quote = JSON.parse(sessionStorage.getItem('quote'))
  return quote && quote.userId === currentUser.value?.id ? quote : null
}

export function saveQuote(costs, offers, offer) {
  const quote = { userId: currentUser.value.id, costs, offers, offer }
  sessionStorage.setItem('quote', JSON.stringify(quote))
}

export function markIssued(policyId) {
  const quote = getQuote()
  if (quote) {
    quote.policyId = policyId
    sessionStorage.setItem('quote', JSON.stringify(quote))
  }
}
