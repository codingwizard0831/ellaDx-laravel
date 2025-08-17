interface Plan {
  name: string;
  initialDosage: string;
  description: string | null;
  program: {
    lengthInWeeks: string;
    name: string;
    medication: {
      name: string;
    };
  };
}
