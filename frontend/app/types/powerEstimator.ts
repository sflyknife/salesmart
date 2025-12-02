export interface Plan {
    name: string
    dailyCharge: number
    peakRate: number
    offPeakRate: number
    offPeakHours: number[]
    weekendPeakRate: number
    weekendOffPeakRate: number
    visible: boolean
}

export type DayName = 'Mon' | 'Tue' | 'Wed' | 'Thu' | 'Fri' | 'Sat' | 'Sun'
export interface DailyUsage {
    day: DayName
    hourlyUsage: Record<string, number>
}
