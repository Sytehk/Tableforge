/** Same-browser transport for an allowlisted display snapshot; it carries no credentials. */
export function openCustomerDisplayChannel(scope: string): BroadcastChannel | null {
  try {
    return typeof BroadcastChannel === 'undefined'
      ? null
      : new BroadcastChannel(`tableforge:customer-display:${scope}`)
  } catch {
    return null
  }
}
