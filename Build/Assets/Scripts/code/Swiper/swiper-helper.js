const validateInput = (input, validOptions, inputName) => {
  if (!validOptions.includes(input)) {
    // eslint-disable-next-line no-console
    console.log(`Invalid ${inputName}: ${input}`);
    return ''; // Return default value for invalid input
  }
  return input;
};

const setColumns = columns => {
  const validColumns = ['1', '2', '3', '4'];
  return validateInput(columns, validColumns, 'column number');
};

const setType = type => {
  const validTypes = ['', 'num'];
  return validateInput(type, validTypes, 'type');
};

const parseClassName = className => {
  const parts = className.split('-');
  return {
    columns: parts[3], // Assuming the column info is always at this index
    type: parts[4] || '' // Default to empty if not present
  };
};

const getCustomizationOptions = swiper => {
  const options = {
    columns: '',
    type: ''
  };

  // Ensure swiper.classList exists
  if (!swiper || !swiper.classList) {
    // eslint-disable-next-line no-console
    console.warn('Invalid swiper element');
    return options;
  }

  const classes = swiper.classList;

  // Combine the two checks into one find condition
  const filteredClass = Array.from(classes).find(
    className => className.includes('swiper-slide-col-') || className.includes('swiper-fade-col-')
  );

  if (filteredClass) {
    try {
      const {columns, type} = parseClassName(filteredClass);
      options.columns = setColumns(columns) || '';
      options.type = setType(type) || '';
    } catch (error) {
      // eslint-disable-next-line no-console
      console.error('Error parsing class or setting options:', error);
    }
  } else {
    // eslint-disable-next-line no-console
    console.warn('No matching class found');
  }

  return options;
};

export default getCustomizationOptions;
