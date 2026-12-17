import type { InjectionKey } from 'vue'

export const abrirContato: InjectionKey<(imovel: string) => void> = Symbol('abrirContato')
