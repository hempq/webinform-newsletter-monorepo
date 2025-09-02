/**
 * @jest-environment jsdom
 */
import React from 'react';
import { render, screen, act } from '@testing-library/react';

jest.mock('../api/mockApi', () => ({
    getStats: jest.fn(),
}));

import { getStats } from '../api/mockApi';
import Counter from './Counter';

describe('Counter', () => {
    beforeEach(() => {
        jest.useFakeTimers();
        jest.spyOn(global, 'setInterval');
        jest.clearAllTimers();
        jest.resetAllMocks();
    });

    afterEach(() => {
        jest.runOnlyPendingTimers();
        jest.useRealTimers();
    });

    test('renders count and last subscriber from API', async () => {
        getStats.mockResolvedValueOnce({
            count: 3,
            last: { name: 'Jane Doe', email: 'jane@example.com' },
        });

        render(<Counter />);

        expect(await screen.findByText(/Szám:\s*3/)).toBeInTheDocument();
        expect(
            await screen.findByText(/Legutóbbi:\s*Jane Doe <jane@example.com>/)
        ).toBeInTheDocument();

        // Interval is set up
        expect(setInterval).toHaveBeenCalled();
    });

    test('exposes reload() via ref and refreshes the stats', async () => {
        getStats
            .mockResolvedValueOnce({
                count: 1,
                last: { name: 'Alice', email: 'alice@example.com' },
            })
            .mockResolvedValueOnce({
                count: 2,
                last: { name: 'Bob', email: 'bob@example.com' },
            });

        const ref = React.createRef();
        render(<Counter ref={ref} />);

        expect(await screen.findByText(/Szám:\s*1/)).toBeInTheDocument();
        expect(
            screen.getByText(/Legutóbbi:\s*Alice <alice@example.com>/)
        ).toBeInTheDocument();

        await act(async () => {
            await ref.current?.reload();
        });

        expect(await screen.findByText(/Szám:\s*2/)).toBeInTheDocument();
        expect(
            screen.getByText(/Legutóbbi:\s*Bob <bob@example.com>/)
        ).toBeInTheDocument();
    });

    test('auto-refreshes every 5 seconds', async () => {
        getStats
            .mockResolvedValueOnce({
                count: 5,
                last: { name: 'A', email: 'a@ex.com' },
            })
            .mockResolvedValueOnce({
                count: 6,
                last: { name: 'B', email: 'b@ex.com' },
            });

        render(<Counter />);

        expect(await screen.findByText(/Szám:\s*5/)).toBeInTheDocument();

        await act(async () => {
            jest.advanceTimersByTime(5000);
        });

        expect(await screen.findByText(/Szám:\s*6/)).toBeInTheDocument();
    });
});
