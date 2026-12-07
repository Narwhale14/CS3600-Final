export function formatNumber(value: number, decimals: number = 2): string {
	if(isNaN(value)) return '0';
	return new Intl.NumberFormat('en-US', { minimumFractionDigits: decimals, maximumFractionDigits: decimals }).format(value);
}

export function formatDate(date: string): string {
	return new Date(date.replace(' ', 'T')).toLocaleDateString('en-US', { month: '2-digit', day: '2-digit', year: 'numeric' });
}
