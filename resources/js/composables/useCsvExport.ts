export function useCsvExport() {
    const downloadCsv = (data: any[], headers: string[], filename: string) => {
        const csvContent =
            'data:text/csv;charset=utf-8,' +
            headers.join(',') +
            '\n' +
            data
                .map((row) =>
                    headers
                        .map((header) => {
                            const value = row[header] || '';

                            // Escape quotes and wrap in quotes if contains comma, quote, or newline
                            if (
                                value.toString().includes(',') ||
                                value.toString().includes('"') ||
                                value.toString().includes('\n')
                            ) {
                                return (
                                    '"' +
                                    value.toString().replace(/"/g, '""') +
                                    '"'
                                );
                            }

                            return value;
                        })
                        .join(','),
                )
                .join('\n');

        const encodedUri = encodeURI(csvContent);
        const link = document.createElement('a');
        link.setAttribute('href', encodedUri);
        link.setAttribute('download', filename);
        document.body.appendChild(link);
        link.click();
        document.body.removeChild(link);
    };

    return {
        downloadCsv,
    };
}
