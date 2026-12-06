export function onlyDigits(value: string): string {
  return value.replace(/\D/g, '')
}

// Converte "R$ 450.000,00" -> 450000.00
export function currencyToNumber(value: string): number {
  const digits = onlyDigits(value)
  if (!digits) return 0
  return Number(digits) / 100
}